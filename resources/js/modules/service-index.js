import gsap from 'gsap';

/** On the services page, the row's photo follows the pointer up and
 * down, in the open column between the description and the arrow. */
export function initServiceIndex() {
    const index = document.querySelector('[data-index]');
    if (!index) return;

    gsap.matchMedia().add('(min-width: 1024px) and (hover: hover) and (prefers-reduced-motion: no-preference)', () => {
        const events = new AbortController();
        const { signal } = events;

        index.querySelectorAll('button').forEach((row) => {
            const thumb = row.querySelector('.index__thumb');
            const x = gsap.quickTo(thumb, 'x', { duration: 0.6 });
            const y = gsap.quickTo(thumb, 'y', { duration: 0.6 });
            const place = (event) => [
                window.innerWidth * (0.725 + 0.012 * (event.clientX / window.innerWidth)),
                gsap.utils.clamp(16, Math.max(16, window.innerHeight - thumb.offsetHeight - 16), event.clientY - thumb.offsetHeight / 2),
            ];

            row.addEventListener('pointerenter', (event) => {
                const [left, top] = place(event);
                x(left, left);
                y(top, top);
                gsap.to(thumb, { opacity: 1, clipPath: 'inset(0% 0%)', duration: 0.6, ease: 'expo.out', overwrite: 'auto' });
            }, { signal });
            row.addEventListener('pointermove', (event) => {
                const [left, top] = place(event);
                x(left);
                y(top);
            }, { signal });
            row.addEventListener('pointerleave', () => {
                gsap.to(thumb, { opacity: 0, clipPath: 'inset(50% 0%)', duration: 0.4, overwrite: 'auto' });
            }, { signal });
        });

        return () => events.abort();
    });
}
