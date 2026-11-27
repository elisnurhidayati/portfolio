function initSkills(root) {
    const track = root.querySelector("[data-skills-track]");
    if (!track) return;

    const prev = root.querySelector("[data-skills-prev]");
    const next = root.querySelector("[data-skills-next]");
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    function updateNav() {
        const max = track.scrollWidth - track.clientWidth - 4;
        const scrollable = max > 0;

        if (prev) prev.hidden = !scrollable;
        if (next) next.hidden = !scrollable;

        if (prev) prev.disabled = track.scrollLeft <= 4;
        if (next) next.disabled = track.scrollLeft >= max;
    }

    function scrollByPage(direction) {
        track.scrollBy({
            left: direction * Math.round(track.clientWidth * 0.8),
            behavior: reduceMotion.matches ? "auto" : "smooth",
        });
    }

    prev?.addEventListener("click", () => scrollByPage(-1));
    next?.addEventListener("click", () => scrollByPage(1));

    track.addEventListener("scroll", updateNav, { passive: true });
    window.addEventListener("resize", updateNav);
    if ("ResizeObserver" in window) new ResizeObserver(updateNav).observe(track);

    updateNav();
}

function bootSkills() {
    document.querySelectorAll("[data-skills]").forEach(initSkills);
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bootSkills, { once: true });
} else {
    bootSkills();
}