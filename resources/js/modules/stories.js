import Swiper from 'swiper';
import { A11y, Keyboard, Navigation } from 'swiper/modules';
import { prefersMotion } from './media';

export function initStories() {
    const slider = document.querySelector('[data-stories]');
    if (!slider) return;

    const section = slider.closest('section');
    new Swiper(slider, {
        modules: [A11y, Keyboard, Navigation],
        slidesPerView: 'auto',
        speed: prefersMotion() ? 900 : 0,
        grabCursor: true,
        keyboard: { enabled: true, onlyInViewport: true },
        navigation: { prevEl: section.querySelector('[data-stories-prev]'), nextEl: section.querySelector('[data-stories-next]'), addIcons: false },
        a11y: { prevSlideMessage: 'Previous story', nextSlideMessage: 'Next story' },
    });
}
