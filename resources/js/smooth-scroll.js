import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!reduce) {
    // Muat CSS Lenis hanya saat smooth scroll aktif
    import('lenis/dist/lenis.css');
    document.documentElement.style.scrollBehavior = 'auto';

    const lenis = new Lenis({
        lerp: 0.085,
        wheelMultiplier: 0.95,
        smoothWheel: true,
    });

    lenis.on('scroll', ScrollTrigger.update);

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }

    requestAnimationFrame(raf);

    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    });

    document.querySelectorAll('a[href*="#"]').forEach((a) => {
        a.addEventListener('click', (e) => {
            const url = new URL(a.href, location.href);
            if (url.pathname !== location.pathname) return;
            const target = url.hash ? document.querySelector(url.hash) : null;
            if (!target && url.hash !== '#top') return;
            e.preventDefault();
            lenis.scrollTo(url.hash === '#top' ? 0 : target, {
                offset: 0,
                duration: 1.1,
            });
        });
    });
} else {
    document.documentElement.style.overflow = '';
    document.body.style.overflow = '';
}