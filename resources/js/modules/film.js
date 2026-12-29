import { prefersMotion } from './media';

/** Plays the film only while it is on screen, and never against the visitor's wishes. */
export function initFilm() {
    const video = document.querySelector('[data-film]');
    if (!video) return;

    const toggle = document.querySelector('[data-film-toggle]');
    let wanted = prefersMotion();
    const label = () => { toggle.textContent = video.paused ? 'Play film' : 'Pause film'; };
    // Browsers may refuse to autoplay (battery saver, for one). The button still works.
    const play = () => video.play().catch(() => {});

    video.controls = false;
    toggle.hidden = false;
    ['play', 'pause'].forEach((name) => video.addEventListener(name, label));
    toggle.addEventListener('click', () => {
        wanted = video.paused;
        if (wanted) play();
        else video.pause();
    });

    new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting && wanted) play();
        else video.pause();
    }, { threshold: 0.25 }).observe(video);
}
