import { lockScroll } from './scroll';

export function initHeader() {
    const header = document.querySelector('[data-header]');
    const toggle = header.querySelector('[data-menu-toggle]');
    const menu = header.querySelector('[data-menu]');
    const label = toggle.querySelector('.menu-toggle__label');
    let last = window.scrollY;

    const onScroll = () => {
        const y = window.scrollY;
        if (Math.abs(y - last) < 6 && y > 40) return;
        header.classList.toggle('is-solid', y > 40);
        header.classList.toggle('is-hidden', y > last && y > 200);
        last = y;
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        label.textContent = open ? 'Close' : 'Menu';
        menu.classList.toggle('is-open', open);
        header.classList.toggle('is-menu-open', open);
        document.querySelectorAll('main, footer').forEach((el) => { el.inert = open; });
        lockScroll(open);
    };
    const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

    toggle.addEventListener('click', () => setOpen(!isOpen()));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false);
            toggle.focus();
        }
    });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', () => isOpen() && setOpen(false));
}
