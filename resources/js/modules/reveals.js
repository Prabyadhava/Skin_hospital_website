import gsap from 'gsap';
import { SplitText } from 'gsap/SplitText';
import { MOTION } from './media';

export function initReveals() {
    gsap.matchMedia().add(MOTION, () => {
        const when = (trigger, start = 'top 84%') => ({ trigger, start, once: true });

        gsap.utils.toArray('[data-lines]').forEach((el) => {
            const split = SplitText.create(el, { type: 'lines', mask: 'lines', linesClass: 'line' });
            // Hand the text back once it has played so it can rewrap on resize.
            gsap.from(split.lines, { yPercent: 135, duration: 1.2, stagger: 0.1, ease: 'expo.out', scrollTrigger: when(el), onComplete: () => split.revert() });
        });

        gsap.utils.toArray('[data-reveal]').forEach((el) => {
            gsap.from(el, { autoAlpha: 0, y: 32, delay: 0.15, scrollTrigger: when(el, 'top 90%') });
        });

        gsap.utils.toArray('[data-mask]').forEach((el) => {
            gsap.from(el, { clipPath: 'inset(100% 0% 0% 0%)', duration: 1.5, ease: 'expo.inOut', scrollTrigger: when(el, 'top 78%'), clearProps: 'clipPath' });
        });

        gsap.utils.toArray('[data-parallax]').forEach((el) => {
            const amount = Number(el.dataset.parallax);
            gsap.fromTo(el, { yPercent: -amount }, { yPercent: amount, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
        });

        gsap.utils.toArray('[data-drift]').forEach((el) => {
            gsap.fromTo(el, { y: 60 }, { y: Number(el.dataset.drift), ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } });
        });

        gsap.utils.toArray('[data-journey]').forEach((el) => {
            gsap.from(el.children, { clipPath: 'inset(-10px 100% -10px 0px)', duration: 1.1, stagger: 0.22, ease: 'power3.inOut', scrollTrigger: when(el), clearProps: 'clipPath' });
        });

        gsap.utils.toArray('[data-evening]').forEach((el) => {
            gsap.from(el.querySelectorAll('[data-slot]'), { clipPath: 'inset(0% 100% 0% 0%)', duration: 0.9, stagger: 0.18, ease: 'power3.inOut', scrollTrigger: when(el), clearProps: 'clipPath' });
        });
    });
}
