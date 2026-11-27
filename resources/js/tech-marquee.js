const DEFAULT_SPEED = 40; // px per detik

function initTechMarquee(root) {
    if (root.dataset.marqueeReady) return;

    const track = root.querySelector("[data-marquee-track]");
    const group = root.querySelector("[data-marquee-group]");

    if (!track || !group || !track.animate) return;

    root.dataset.marqueeReady = "true";

    const baseSpeed = Number(root.dataset.speed || DEFAULT_SPEED);
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    let animation = null;
    let hovering = false;

    /** Pengguna "kurangi gerakan": tetap bergerak, tapi setengah kecepatan. */
    function getSpeed() {
        return reduceMotion.matches ? baseSpeed / 2 : baseSpeed;
    }

    /** (Re)start animasi; posisi terakhir dipertahankan agar tidak melompat. */
    function start() {
        const width = group.getBoundingClientRect().width;
        if (!width) return;

        const duration = (width / getSpeed()) * 1000;
        let progress = 0;

        if (animation) {
            progress = animation.effect.getComputedTiming().progress || 0;
            animation.cancel();
        }

        animation = track.animate(
            [
                { transform: "translate3d(0, 0, 0)" },
                { transform: `translate3d(${-width}px, 0, 0)` },
            ],
            { duration, iterations: Infinity, easing: "linear" }
        );

        animation.currentTime = progress * duration;

        if (hovering) animation.pause();
    }

    /* Jeda saat hover (mouse/pen saja; sentuhan diabaikan agar tidak "menempel" terjeda) */
    root.addEventListener("pointerenter", (event) => {
        if (event.pointerType === "touch") return;
        hovering = true;
        animation?.pause();
    });

    root.addEventListener("pointerleave", (event) => {
        if (event.pointerType === "touch") return;
        hovering = false;
        animation?.play();
    });

    /* Hitung ulang saat ukuran / font / preferensi gerak berubah */
    if ("ResizeObserver" in window) {
        new ResizeObserver(start).observe(group);
    }

    document.fonts?.ready.then(start);
    reduceMotion.addEventListener?.("change", start);

    start();
}

function bootTechMarquee() {
    document.querySelectorAll("[data-tech-marquee]").forEach(initTechMarquee);
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bootTechMarquee, { once: true });
} else {
    bootTechMarquee();
}