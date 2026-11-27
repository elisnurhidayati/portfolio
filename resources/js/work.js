import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

function initWork(root) {
    const track = root.querySelector("[data-work-track]");
    if (!track) return;

    const cards = [...track.querySelectorAll("[data-work-card]")];
    const filters = [...root.querySelectorAll("[data-work-filter]")];
    const prev = root.querySelector("[data-work-prev]");
    const next = root.querySelector("[data-work-next]");
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    const behavior = () => (reduceMotion.matches ? "auto" : "smooth");

    function updateNav() {
        const max = track.scrollWidth - track.clientWidth - 1;
        if (prev) prev.disabled = track.scrollLeft <= 0;
        if (next) next.disabled = track.scrollLeft >= max;
    }

    function animateVisibleCards(visibleCards, { staggerEach = 0.06 } = {}) {
        if (reduceMotion.matches || !visibleCards.length) return;

        gsap.killTweensOf(visibleCards);
        gsap.fromTo(
            visibleCards,
            { autoAlpha: 0, y: 18, scale: 0.98 },
            {
                autoAlpha: 1,
                y: 0,
                scale: 1,
                duration: 0.45,
                stagger: { each: staggerEach, from: "start" },
                ease: "power3.out",
                clearProps: "transform,opacity,visibility",
            }
        );
    }

    function applyFilter(value) {
        const visibleCards = [];

        cards.forEach((card) => {
            const match = value === "all" || card.dataset.category === value;
            card.hidden = !match;
            if (match) visibleCards.push(card);
        });

        filters.forEach((button) => {
            button.setAttribute(
                "aria-pressed",
                String(button.dataset.workFilter === value)
            );
        });

        track.scrollTo({ left: 0, behavior: "auto" });
        animateVisibleCards(visibleCards, { staggerEach: 0.055 });
        updateNav();
        ScrollTrigger.refresh();
    }

    function bindCardHover() {
        if (reduceMotion.matches || !window.matchMedia("(hover: hover)").matches) return;

        cards.forEach((card) => {
            const lift = gsap.quickTo(card, "y", { duration: 0.3, ease: "power3.out" });
            const scale = gsap.quickTo(card, "scale", { duration: 0.3, ease: "power3.out" });

            card.addEventListener("mouseenter", () => {
                lift(-6);
                scale(1.015);
            });

            card.addEventListener("mouseleave", () => {
                lift(0);
                scale(1);
            });
        });
    }

    function scrollByPage(direction) {
        track.scrollBy({
            left: direction * Math.round(track.clientWidth * 0.8),
            behavior: behavior(),
        });
    }

    filters.forEach((button) =>
        button.addEventListener("click", () => applyFilter(button.dataset.workFilter))
    );

    prev?.addEventListener("click", () => scrollByPage(-1));
    next?.addEventListener("click", () => scrollByPage(1));

    track.addEventListener("scroll", updateNav, { passive: true });
    window.addEventListener("resize", updateNav);

    if ("ResizeObserver" in window) new ResizeObserver(updateNav).observe(track);

    bindCardHover();

    if (!reduceMotion.matches) {
        ScrollTrigger.create({
            trigger: track,
            start: "top 90%",
            once: true,
            onEnter: () => animateVisibleCards(cards.filter((c) => !c.hidden), { staggerEach: 0.07 }),
        });
    }

    updateNav();
}

function bootWork() {
    document.querySelectorAll("[data-work]").forEach(initWork);
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bootWork, { once: true });
} else {
    bootWork();
}