import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function intro() {
    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
    tl.fromTo('[data-hero-line]', { yPercent: 100 }, { yPercent: 0, duration: 0.95, stagger: 0.1 }, 0.1)
      .fromTo('[data-hero-fade]', { autoAlpha: 0, y: 14 }, { autoAlpha: 1, y: 0, duration: 0.8, stagger: 0.08 }, 0.35);
}

function reveals() {
    gsap.utils.toArray('[data-reveal]').forEach((el) => {
        gsap.fromTo(
            el,
            { autoAlpha: 0, y: 22 },
            {
                autoAlpha: 1,
                y: 0,
                duration: 0.75,
                ease: 'power2.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 94%',
                    once: true,
                },
            }
        );
    });
}

function staggerGroups() {
    gsap.utils.toArray('[data-stagger-group]').forEach((group) => {
        const items = group.querySelectorAll('[data-stagger-item]');
        if (!items.length) return;

        gsap.fromTo(
            items,
            { autoAlpha: 0, y: 18 },
            {
                autoAlpha: 1,
                y: 0,
                duration: 0.65,
                stagger: {
                    each: 0.08,
                    from: 'start',
                },
                ease: 'power2.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: group,
                    start: 'top 92%',
                    once: true,
                },
            }
        );
    });
}

function timelineLine() {
    const line = document.querySelector('[data-timeline-line]');
    if (!line) return;
    gsap.fromTo(line, { scaleY: 0 }, {
        scaleY: 1,
        ease: 'none',
        scrollTrigger: {
            trigger: line.parentElement,
            start: 'top 75%',
            end: 'bottom 65%',
            scrub: 0.6,
        },
    });
}

function magnetic() {
    document.querySelectorAll('[data-magnetic]').forEach((el) => {
        const x = gsap.quickTo(el, 'x', { duration: 0.35, ease: 'power3' });
        const y = gsap.quickTo(el, 'y', { duration: 0.35, ease: 'power3' });
        el.addEventListener('mousemove', (e) => {
            const r = el.getBoundingClientRect();
            x((e.clientX - (r.left + r.width / 2)) * 0.25);
            y((e.clientY - (r.top + r.height / 2)) * 0.25);
        });
        el.addEventListener('mouseleave', () => { x(0); y(0); });
    });
}

if (!reduce) {
    intro();
    reveals();
    staggerGroups();
    timelineLine();
    if (window.matchMedia('(hover: hover)').matches) magnetic();
}