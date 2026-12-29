import gsap from 'gsap';
import { SplitText } from 'gsap/SplitText';
import { MOTION, STAGE } from './media';
import { scrollToY } from './scroll';

export function initTreatments() {
    const section = document.querySelector('[data-treatments-section]');
    if (!section) return;

    const track = section.querySelector('[data-track]');
    const panels = gsap.utils.toArray('[data-panel]', section);
    const mm = gsap.matchMedia();

    mm.add(STAGE, () => {
        const steps = [...section.querySelectorAll('[data-track-step]')];
        const progress = section.querySelector('[data-track-progress]');
        const events = new AbortController();
        const { signal } = events;
        const distance = () => track.scrollWidth - window.innerWidth;
        const splits = [];

        const setEnds = (value) => {
            steps[0].setAttribute('aria-disabled', String(value <= 0.002));
            steps[1].setAttribute('aria-disabled', String(value >= 0.998));
        };
        setEnds(0);

        // One pixel of page scroll moves the track one pixel sideways.
        const travel = gsap.to(track, {
            x: () => -distance(),
            ease: 'none',
            scrollTrigger: {
                trigger: section,
                start: 'top top',
                end: () => `+=${distance()}`,
                pin: true,
                scrub: true,
                anticipatePin: 1,
                invalidateOnRefresh: true,
                onUpdate: ({ progress: value }) => {
                    gsap.set(progress, { scaleX: value });
                    setEnds(value);
                },
            },
        });

        panels.forEach((panel, index) => {
            const mask = panel.querySelector('[data-panel-mask]');
            if (!mask) return;

            const image = panel.querySelector('[data-panel-image]');
            const heading = SplitText.create(panel.querySelector('[data-panel-title] a'), { type: 'lines', mask: 'lines', linesClass: 'line' });
            splits.push(heading);

            // The first image is already on screen, so it opens as the section arrives.
            const first = index === 1;
            const when = (start) => (first
                ? { trigger: section, start: 'top 45%' }
                : { trigger: panel, containerAnimation: travel, start });

            const from = panel.matches('.panel--arch, .panel--round') ? 'inset(100% 0% 0% 0%)' : 'inset(0% 0% 0% 100%)';
            gsap.fromTo(mask, { clipPath: from }, {
                clipPath: 'inset(0% 0% 0% 0%)', duration: 1.4, ease: 'expo.inOut', scrollTrigger: when('left 88%'),
            });
            gsap.fromTo(image, { xPercent: -5, scale: 1.14 }, {
                xPercent: 5, ease: 'none',
                scrollTrigger: { trigger: panel, containerAnimation: travel, start: 'left right', end: 'right left', scrub: true },
            });
            gsap.from(heading.lines, { yPercent: 135, stagger: 0.1, duration: 1.1, ease: 'expo.out', delay: 0.35, scrollTrigger: when('left 72%') });
            gsap.from(panel.querySelectorAll('[data-panel-text]'), { autoAlpha: 0, y: 24, stagger: 0.1, delay: 0.55, scrollTrigger: when('left 72%') });
        });

        // Arrows and keyboard focus both move through the page scroll.
        const { scrollTrigger } = travel;
        const target = (panel) => gsap.utils.clamp(0, distance(), panel.offsetLeft - window.innerWidth * 0.04);
        const goTo = (x) => scrollToY(scrollTrigger.start + x);

        steps.forEach((button) => button.addEventListener('click', () => {
            const now = scrollTrigger.progress * distance();
            const stops = panels.map(target);
            const next = Number(button.dataset.trackStep) > 0
                ? stops.find((x) => x > now + 12)
                : stops.findLast((x) => x < now - 12);
            if (next !== undefined) goTo(next);
        }, { signal }));

        track.addEventListener('focusin', (event) => {
            if (event.target.matches(':focus-visible')) goTo(target(event.target.closest('[data-panel]')));
        }, { signal });

        return () => {
            events.abort();
            splits.forEach((split) => split.revert());
        };
    });

    // Phones and tablets: normal scrolling, each image opens as it arrives.
    mm.add(`(max-width: 1023px) and ${MOTION}`, () => {
        panels.forEach((panel) => {
            const mask = panel.querySelector('[data-panel-mask]');
            if (!mask) return;
            const scrollTrigger = { trigger: panel, start: 'top 82%' };
            gsap.from(mask, { clipPath: 'inset(100% 0% 0% 0%)', duration: 1.2, ease: 'expo.inOut', scrollTrigger });
            gsap.from(panel.querySelector('[data-panel-image]'), { scale: 1.25, duration: 1.8, ease: 'expo.out', scrollTrigger });
            gsap.from(panel.querySelector('.panel__copy').children, { autoAlpha: 0, y: 24, stagger: 0.08, delay: 0.4, scrollTrigger });
        });
    });
}
