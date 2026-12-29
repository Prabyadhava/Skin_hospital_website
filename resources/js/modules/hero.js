import gsap from 'gsap';
import { SplitText } from 'gsap/SplitText';
import { MOTION, STAGE } from './media';

export function initHero() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;

    const part = (name) => hero.querySelector(`[data-hero-${name}]`);
    const mm = gsap.matchMedia();

    mm.add(STAGE, () => {
        const title = SplitText.create(part('title'), { type: 'lines', mask: 'lines', linesClass: 'line' });
        const photo = part('image').querySelector('img');
        const words = SplitText.create(part('words'), { type: 'words' });

        // On load: the veil lifts off the photo while the headline rises.
        gsap.timeline()
            .to(part('veil'), { yPercent: 101, duration: 1.6, ease: 'expo.inOut' })
            .from(photo, { scale: 1.25, duration: 2.4, ease: 'expo.out' }, 0.35)
            .from(title.lines, { yPercent: 135, duration: 1.3, stagger: 0.12, ease: 'expo.out' }, 0.45)
            .from(part('support').children, { autoAlpha: 0, y: 24, stagger: 0.12 }, 1.1);

        // On scroll: the camera moves in on the photo, then the mission appears over it.
        gsap.timeline({
            defaults: { ease: 'none' },
            scrollTrigger: { trigger: part('stage'), start: 'top top', end: '+=180%', pin: true, scrub: true, anticipatePin: 1 },
        })
            .to(part('copy'), { yPercent: -18, autoAlpha: 0, duration: 0.36 }, 0)
            .fromTo(part('image'), { scale: 1 }, { scale: 1.4, duration: 1 }, 0)
            .to(part('scrim'), { opacity: 0.84, duration: 0.2 }, 0.26)
            .fromTo(part('mission'), { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.05 }, 0.36)
            .fromTo(words.words, { opacity: 0.12 }, { opacity: 1, duration: 0.06, stagger: { amount: 0.42 } }, 0.38);

        return () => { title.revert(); words.revert(); };
    });

    mm.add(`(max-width: 1023px) and ${MOTION}`, () => {
        gsap.from(part('image'), { scale: 1.3, duration: 2, ease: 'expo.out' });
        gsap.from(part('media'), { clipPath: 'inset(0% 0% 100% 0%)', duration: 1.4, ease: 'expo.inOut' });
    });
}
