import { prefersMotion } from './media';

/** Loads the Lottie player only when an animation is about to be seen. */
export function initLottie() {
    const holders = document.querySelectorAll('[data-lottie]');
    if (!holders.length) return;

    const observer = new IntersectionObserver((entries) => entries.forEach(async ({ isIntersecting, target }) => {
        if (!isIntersecting) return;
        observer.unobserve(target);
        const { default: lottie } = await import('lottie-web/build/player/lottie_light');
        const moving = prefersMotion();
        const animation = lottie.loadAnimation({ container: target, path: target.dataset.lottie, renderer: 'svg', loop: moving, autoplay: moving });
        if (!moving) animation.addEventListener('DOMLoaded', () => animation.goToAndStop(20, true));
        else new IntersectionObserver(([entry]) => (entry.isIntersecting ? animation.play() : animation.pause())).observe(target);
    }), { rootMargin: '200px' });
    holders.forEach((el) => observer.observe(el));
}
