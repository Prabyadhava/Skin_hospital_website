import gsap from 'gsap';
import { prefersMotion } from './media';
import { lockScroll } from './scroll';

/** Full-screen treatment view. The clicked image grows into place. */
export function initDetail() {
    const dialog = document.querySelector('[data-detail]');
    if (!dialog) return;

    const items = JSON.parse(document.querySelector('[data-treatments]').textContent);
    const part = (name) => dialog.querySelector(`[data-detail-${name}]`);
    const media = part('media');
    const body = part('body');
    let current = 0;
    let busy = false;
    let photos = false; // opened from the photo grid, so keep showing photos

    const picture = (item) => (photos && item.photo_url) || item.image_url;

    const list = (element, lines) => {
        element.replaceChildren(...lines.map((line) => Object.assign(document.createElement('li'), { textContent: line })));
        element.hidden = !lines.length;
    };

    const fill = (index) => {
        current = (index + items.length) % items.length;
        const item = items[current];
        part('title').textContent = item.name;
        part('description').textContent = item.description;
        part('news').textContent = item.care.good_news;
        list(part('symptoms'), item.care.symptoms);
        list(part('reasons'), item.care.reasons);
        list(part('avoid'), item.care.avoid);
        part('food').textContent = item.care.food_note;
        body.scrollTop = 0;
        part('book').href = item.booking_url;
        part('whatsapp').href = item.whatsapp_url;
        return item;
    };

    const open = (slug, source) => {
        if (busy || dialog.open) return;
        photos = Boolean(source?.closest('[data-photos]'));
        const item = fill(items.findIndex((entry) => entry.slug === slug));
        const image = media.querySelector('img');
        const from = source?.getBoundingClientRect();
        image.src = picture(item);
        dialog.showModal();
        lockScroll(true);
        body.scrollTop = 0;
        if (!prefersMotion()) return;

        busy = true;
        const to = media.getBoundingClientRect();
        const timeline = gsap.timeline({ onComplete: () => { busy = false; } });
        if (from?.width && from.right > 0 && from.left < window.innerWidth) {
            timeline.fromTo(media,
                { left: from.left, top: from.top, width: from.width, height: from.height },
                { left: to.left, top: to.top, width: to.width, height: to.height, duration: 1, ease: 'expo.inOut', clearProps: 'all' });
        } else {
            timeline.from(media, { clipPath: 'inset(100% 0% 0% 0%)', duration: 0.9, ease: 'expo.inOut', clearProps: 'all' });
        }
        timeline
            .from(body, { clipPath: 'inset(0% 0% 0% 100%)', duration: 0.9, ease: 'expo.inOut', clearProps: 'clipPath' }, 0.1)
            .from(body.children, { autoAlpha: 0, y: 28, stagger: 0.07, duration: 0.7, clearProps: 'all' }, 0.65);
    };

    const step = (direction) => {
        if (busy) return;
        if (!prefersMotion()) {
            media.querySelector('img').src = picture(fill(current + direction));
            return;
        }
        busy = true;
        const old = media.querySelector('img');
        const next = old.cloneNode();
        const copy = [part('title'), part('description'), part('news'), part('care')];

        gsap.to(copy, { autoAlpha: 0, y: -16, duration: 0.3, stagger: 0.05, ease: 'power2.in', onComplete: async () => {
            next.src = picture(fill(current + direction));
            await next.decode().catch(() => {});
            media.append(next);
            gsap.timeline({ onComplete: () => { old.remove(); busy = false; } })
                .fromTo(next, { clipPath: direction > 0 ? 'inset(0% 0% 0% 100%)' : 'inset(0% 100% 0% 0%)', scale: 1.2 }, { clipPath: 'inset(0% 0% 0% 0%)', scale: 1, duration: 0.95, ease: 'expo.inOut' })
                .fromTo(copy, { autoAlpha: 0, y: 28 }, { autoAlpha: 1, y: 0, stagger: 0.08, duration: 0.6 }, 0.4);
        } });
    };

    const close = () => {
        if (busy) return;
        if (!prefersMotion()) { dialog.close(); return; }
        busy = true;
        gsap.to(dialog, { clipPath: 'inset(0% 0% 100% 0%)', duration: 0.7, ease: 'expo.inOut', onComplete: () => {
            dialog.close();
            gsap.set(dialog, { clearProps: 'clipPath' });
            busy = false;
        } });
    };

    document.querySelectorAll('[data-open-treatment]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            if (event.metaKey || event.ctrlKey || event.shiftKey) return;
            event.preventDefault();
            const source = trigger.closest('[data-card]')?.querySelector('[data-card-image]')
                ?? trigger.closest('[data-panel]')?.querySelector('[data-panel-mask]') ?? trigger.querySelector('.index__thumb');
            open(trigger.dataset.openTreatment, source);
        });
    });
    part('close').addEventListener('click', close);
    dialog.querySelectorAll('[data-detail-step]').forEach((button) => button.addEventListener('click', () => step(Number(button.dataset.detailStep))));
    dialog.addEventListener('cancel', (event) => { event.preventDefault(); close(); });
    dialog.addEventListener('close', () => lockScroll(false));
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') step(1);
        if (event.key === 'ArrowLeft') step(-1);
    });
}
