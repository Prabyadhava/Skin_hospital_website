import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import { initScroll } from './modules/scroll';
import { initHeader } from './modules/header';
import { initHero } from './modules/hero';
import { initFragments } from './modules/fragments';
import { initTreatments } from './modules/treatments';
import { initDetail } from './modules/detail';
import { initStories } from './modules/stories';
import { initReveals } from './modules/reveals';
import { initSchedule } from './modules/schedule';
import { initServiceIndex } from './modules/service-index';
import { initBooking } from './modules/booking';
import { initFilm } from './modules/film';
import { initLottie } from './modules/lottie';

gsap.registerPlugin(ScrollTrigger, SplitText);
gsap.defaults({ ease: 'power3.out', duration: 1 });

// Things people need to use the site come first and never wait on fonts.
initScroll();
initHeader();
initDetail();
initStories();
initSchedule();
initServiceIndex();
initBooking();
initFilm();
initLottie();

// Pinned sections change the page height, so they are measured once fonts are
// in, and set up in page order before the reveals that sit below them.
const fontsReady = Promise.race([document.fonts.ready, new Promise((done) => setTimeout(done, 1500))]);
fontsReady.then(() => {
    initHero();
    initFragments();
    initTreatments();
    initReveals();
    ScrollTrigger.sort();
    ScrollTrigger.refresh();
});
