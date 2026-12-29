// Keep STAGE identical to the media query in hero and treatments CSS.
export const STAGE = '(min-width: 1024px) and (min-height: 560px) and (prefers-reduced-motion: no-preference)';
export const MOTION = '(prefers-reduced-motion: no-preference)';
export const prefersMotion = () => window.matchMedia(MOTION).matches;
