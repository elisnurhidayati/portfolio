function initCerts(root) {
    const track = root.querySelector("[data-certs-track]");
    const prev = root.querySelector("[data-certs-prev]");
    const next = root.querySelector("[data-certs-next]");
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    const behavior = () => (reduceMotion.matches ? "auto" : "smooth");

    /* ---------- carousel ---------- */

    function updateNav() {
        if (!track) return;
        const max = track.scrollWidth - track.clientWidth - 4;
        const scrollable = max > 0;

        // tidak ada yang perlu digeser → sembunyikan panah (bukan sekadar nonaktif)
        if (prev) prev.hidden = !scrollable;
        if (next) next.hidden = !scrollable;

        if (prev) prev.disabled = track.scrollLeft <= 4;
        if (next) next.disabled = track.scrollLeft >= max;
    }

    function scrollTrack(direction) {
        track.scrollBy({
            left: direction * Math.round(track.clientWidth * 0.8),
            behavior: behavior(),
        });
    }

    if (track) {
        prev?.addEventListener("click", () => scrollTrack(-1));
        next?.addEventListener("click", () => scrollTrack(1));
        track.addEventListener("scroll", updateNav, { passive: true });
        window.addEventListener("resize", updateNav);
        if ("ResizeObserver" in window) new ResizeObserver(updateNav).observe(track);
        updateNav();
    }

    /* ---------- modal ---------- */

    const syncScrollLock = () => {
        const anyOpen = root.querySelector("dialog[open]") !== null;
        document.documentElement.classList.toggle("overflow-hidden", anyOpen);
    };

    const updateCounter = (dialog) => {
        const slider = dialog.querySelector("[data-cert-slider]");
        const counter = dialog.querySelector("[data-cert-counter]");
        if (!slider || !counter) return;

        const total = slider.children.length;
        const index = Math.round(slider.scrollLeft / Math.max(slider.clientWidth, 1)) + 1;
        counter.textContent = `${Math.min(index, total)} / ${total}`;
    };

    function slide(dialog, direction) {
        const slider = dialog.querySelector("[data-cert-slider]");
        if (!slider) return;
        slider.scrollBy({ left: direction * slider.clientWidth, behavior: behavior() });
    }

    root.addEventListener("click", (event) => {
        const target = event.target;

        // buka
        const opener = target.closest("[data-cert-open]");
        if (opener) {
            const dialog = document.getElementById(opener.dataset.certOpen);
            if (dialog && !dialog.open) {
                dialog.showModal();
                const slider = dialog.querySelector("[data-cert-slider]");
                if (slider) slider.scrollLeft = 0;
                updateCounter(dialog);
                syncScrollLock();
            }
            return;
        }

        // tutup: tombol X
        if (target.closest("[data-cert-close]")) {
            target.closest("dialog")?.close();
            return;
        }

        // tutup: klik backdrop (target = <dialog> itu sendiri)
        if (target instanceof HTMLDialogElement) {
            target.close();
            return;
        }

        // slider
        const dialog = target.closest("dialog");
        if (!dialog) return;
        if (target.closest("[data-cert-slide-prev]")) slide(dialog, -1);
        if (target.closest("[data-cert-slide-next]")) slide(dialog, 1);
    });

    // dialog "close" tidak bubble → pakai capture
    root.addEventListener("close", syncScrollLock, true);

    root.addEventListener(
        "scroll",
        (event) => {
            if (event.target.matches?.("[data-cert-slider]")) {
                updateCounter(event.target.closest("dialog"));
            }
        },
        true
    );

    // panah kiri/kanan untuk slider saat modal terbuka
    root.addEventListener("keydown", (event) => {
        const dialog = event.target.closest?.("dialog[open]");
        if (!dialog) return;
        if (event.key === "ArrowLeft") slide(dialog, -1);
        if (event.key === "ArrowRight") slide(dialog, 1);
    });
}

function bootCerts() {
    document.querySelectorAll("[data-certs]").forEach(initCerts);
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bootCerts, { once: true });
} else {
    bootCerts();
}