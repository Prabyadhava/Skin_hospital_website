import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { MOTION } from './media';
import { scrollToY } from './scroll';

// Timeline units: each transition lasts 1, with a pause on the whole image between them.
const PAUSE = 0.3;
const STEP = 1 + PAUSE;

const DEFAULTS = {
    columns: [7, 10, 16], // phone, tablet, desktop; rows follow so tiles stay square
    distance: 0.34, // how far tiles travel, as a share of the longer screen side
    rotation: 28, // most a tile turns, in degrees
    zoom: 1.12, // how close the next image starts before it settles
    seed: 7,
};

/** Repeatable random numbers, so a tile takes the same path in both directions. */
function randomiser(seed) {
    let state = seed;
    return (min, max) => {
        state = (state * 16807) % 2147483647;
        return min + ((state - 1) / 2147483646) * (max - min);
    };
}

function makeTiles(columns, rows, ratio, options, random) {
    const tiles = [];
    const longest = Math.max(ratio, 1);

    for (let row = 0; row < rows; row++) {
        for (let column = 0; column < columns; column++) {
            // Direction away from the centre, in units of the stage height.
            const dx = ((column + 0.5) / columns - 0.5) * ratio;
            const dy = (row + 0.5) / rows - 0.5;
            const reach = Math.hypot(dx, dy) / Math.hypot(ratio / 2, 0.5);
            const angle = Math.atan2(dy, dx) + random(-0.5, 0.5);
            const travel = options.distance * longest * random(0.65, 1.25);

            tiles.push({
                column,
                row,
                start: gsap.utils.clamp(0, 0.4, reach * 0.3 + random(0, 0.12)),
                to: {
                    x: Math.cos(angle) * travel,
                    y: Math.sin(angle) * travel,
                    turn: (random(-options.rotation, options.rotation) * Math.PI) / 180,
                    scale: random(0.7, 1.15),
                },
                x: 0, y: 0, turn: 0, scale: 1, alpha: 1,
            });
        }
    }

    // The first tiles to leave are drawn last, so they pass over those still in place.
    return tiles.sort((a, b) => b.start - a.start);
}

/**
 * Breaks each full-screen image into tiles that scatter to reveal the next, driven by scroll.
 * Expects the markup of <x-fragments>. Returns a function that removes the effect.
 */
export function createFragmentTransition(section, settings = {}) {
    const options = { ...DEFAULTS, ...settings };
    const canvas = section.querySelector('[data-fragment-canvas]');
    const context = canvas.getContext('2d');
    const shade = section.querySelector('[data-fragment-shade]');
    const slides = [...section.querySelectorAll('[data-fragment-slide]')];
    const images = slides.map((slide) => slide.querySelector('img'));
    const captions = slides.map((slide) => slide.querySelector('[data-fragment-caption]'));
    if (!context || slides.length < 2) return () => {};

    const events = new AbortController();
    const { signal } = events;
    const frames = []; // each image, already cropped to the stage
    const size = { width: 0, height: 0, columns: 0, rows: 0 };
    let transitions = [];
    let master = null;
    let drawn = '';

    const paintWhole = (frame, zoom = 1) => {
        const width = size.width * zoom;
        const height = size.height * zoom;
        context.drawImage(frame, (size.width - width) / 2, (size.height - height) / 2, width, height);
    };

    const paintTiles = (frame, tiles) => {
        const { width, height, columns, rows } = size;
        tiles.forEach((tile) => {
            if (tile.alpha <= 0.004) return;
            // Whole-pixel edges: neighbouring tiles meet exactly, with no seams.
            const left = Math.round((tile.column * width) / columns);
            const top = Math.round((tile.row * height) / rows);
            const w = Math.round(((tile.column + 1) * width) / columns) - left;
            const h = Math.round(((tile.row + 1) * height) / rows) - top;
            const cos = Math.cos(tile.turn) * tile.scale;
            const sin = Math.sin(tile.turn) * tile.scale;

            context.globalAlpha = tile.alpha;
            context.setTransform(cos, sin, -sin, cos, left + w / 2 + tile.x * height, top + h / 2 + tile.y * height);
            context.drawImage(frame, left, top, w, h, -w / 2, -h / 2, w, h);
        });
        context.setTransform(1, 0, 0, 1, 0, 0);
        context.globalAlpha = 1;
    };

    const draw = (force = false) => {
        if (!master) return;
        const time = master.time();
        const index = Math.min(Math.floor(time / STEP), transitions.length - 1);
        const progress = gsap.utils.clamp(0, 1, time - index * STEP - PAUSE / 2);
        const active = progress < 0.5 ? index : index + 1;
        slides.forEach((slide, i) => slide.classList.toggle('is-current', i === active));

        const key = progress === 0 || progress === 1 ? `whole-${index + progress}` : `${index}-${progress}`;
        if (!force && key === drawn) return;
        drawn = key;

        const current = frames[index];
        const next = frames[index + 1];
        if (progress === 1 && next) paintWhole(next);
        else if (progress > 0 && current && next) {
            paintWhole(next, transitions[index].view.zoom);
            paintTiles(current, transitions[index].tiles);
        } else {
            // Still loading: hold the latest image we have rather than show a gap.
            const ready = frames.slice(0, index + 1).findLast(Boolean);
            if (ready) paintWhole(ready);
            else context.clearRect(0, 0, size.width, size.height);
        }
    };

    // Crop once per size, so scrolling only copies pixels that are ready to use.
    const prepare = async (index) => {
        const image = images[index];
        if (!image.complete || !image.naturalWidth) return;
        await image.decode().catch(() => {});
        if (signal.aborted || !image.naturalWidth) return;

        const { width, height } = size;
        // Slightly oversize, so rounding never leaves a see-through edge.
        const scale = Math.max((width + 4) / image.naturalWidth, (height + 4) / image.naturalHeight);
        const w = image.naturalWidth * scale;
        const h = image.naturalHeight * scale;
        const frame = document.createElement('canvas');
        frame.width = width;
        frame.height = height;
        const pen = frame.getContext('2d');
        pen.imageSmoothingQuality = 'high';
        pen.drawImage(image, (width - w) / 2, (height - h) / 2, w, h);
        frames[index] = frame;
        draw(true);
    };

    const removeTimeline = () => {
        master?.scrollTrigger?.kill();
        master?.revert();
        master = null;
    };

    const buildTimeline = () => {
        removeTimeline();
        const random = randomiser(options.seed);
        const touch = window.matchMedia('(pointer: coarse)').matches;

        master = gsap.timeline({
            onUpdate: draw,
            // Lenis already smooths the wheel; touch scrolling gets a little easing here.
            scrollTrigger: { trigger: section, start: 'top top', end: 'bottom bottom', scrub: touch ? 0.35 : true },
        });

        transitions = slides.slice(1).map((_, index) => {
            const tiles = makeTiles(size.columns, size.rows, size.width / size.height, options, random);
            const view = { zoom: options.zoom };
            const timeline = gsap.timeline();

            tiles.forEach((tile) => {
                timeline
                    .to(tile, { ...tile.to, duration: 0.6, ease: 'power2.inOut' }, tile.start)
                    .to(tile, { alpha: 0, duration: 0.34, ease: 'power1.in' }, tile.start + 0.26);
            });
            timeline
                // The shade is there for the text, so it lifts while the tiles move.
                .fromTo(shade, { opacity: 1 }, { opacity: 0.25, duration: 0.3, ease: 'sine.inOut', immediateRender: false }, 0)
                .fromTo(shade, { opacity: 0.25 }, { opacity: 1, duration: 0.3, ease: 'sine.inOut', immediateRender: false }, 0.62)
                .to(view, { zoom: 1, duration: 1, ease: 'sine.out' }, 0)
                .fromTo(captions[index], { opacity: 1, y: 0 }, { opacity: 0, y: -28, duration: 0.22, ease: 'power1.in', immediateRender: index === 0 }, 0)
                .fromTo(captions[index + 1], { opacity: 0, y: 36 }, { opacity: 1, y: 0, duration: 0.32, ease: 'power2.out' }, 0.68);

            master.add(timeline, index * STEP + PAUSE / 2);
            return { tiles, view };
        });
        master.set({}, {}, transitions.length * STEP);
    };

    const layout = () => {
        const { clientWidth, clientHeight } = canvas;
        if (!clientWidth || !clientHeight) return;
        // The photos are 2000px wide, so more canvas pixels would only cost speed.
        const density = Math.min(window.devicePixelRatio || 1, clientWidth < 640 ? 2 : 1.5, Math.max(1, 2000 / clientWidth));
        const width = Math.round(clientWidth * density);
        const height = Math.round(clientHeight * density);
        if (width === size.width && height === size.height) return;

        const [phone, tablet, desktop] = [options.columns].flat();
        const columns = clientWidth >= 1024 ? desktop ?? phone : clientWidth >= 640 ? tablet ?? phone : phone;
        const rows = Math.max(3, Math.round(clientHeight / (clientWidth / columns)));
        const rebuild = columns !== size.columns || rows !== size.rows;

        Object.assign(size, { width, height, columns, rows });
        canvas.width = width;
        canvas.height = height;
        if (rebuild) buildTimeline();
        images.forEach((_, index) => prepare(index));
        draw(true);
    };

    images.forEach((image, index) => image.addEventListener('load', () => prepare(index), { signal }));

    // Fetch every image shortly before the section arrives.
    const nearby = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        images.forEach((image) => { image.loading = 'eager'; });
        nearby.disconnect();
    }, { rootMargin: '150% 0px' });
    nearby.observe(section);

    // Keyboard focus brings the matching image into view.
    section.addEventListener('focusin', (event) => {
        const index = slides.findIndex((slide) => slide.contains(event.target));
        if (index < 0 || !event.target.matches(':focus-visible')) return;
        const { start, end } = master.scrollTrigger;
        scrollToY(start + ((end - start) * index) / transitions.length);
    }, { signal });

    layout();
    const resize = new ResizeObserver(layout);
    resize.observe(canvas);

    return () => {
        events.abort();
        nearby.disconnect();
        resize.disconnect();
        removeTimeline();
        slides.forEach((slide) => slide.classList.remove('is-current'));
    };
}

/** Starts the effect on every <x-fragments> on the page. */
export function initFragments() {
    const sections = gsap.utils.toArray('[data-fragments]');
    if (!sections.length) return;

    gsap.matchMedia().add(MOTION, () => {
        const removers = sections.map((section) => {
            const { fragments } = section.dataset;
            return createFragmentTransition(section, fragments ? JSON.parse(fragments) : {});
        });
        return () => removers.forEach((remove) => remove());
    });
}
