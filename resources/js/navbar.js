/**
 * Floating Navbar ("Floating Pill")
 *
 * - Di atas halaman  : pill penuh
 * - Setelah scroll   : menyusut jadi lingkaran (logo saja)
 * - Hover / fokus    : memanjang kembali
 * - Klik logo        : pin / unpin (berguna di layar sentuh)
 * - Scrollspy        : menandai link section yang sedang aktif
 */

const COLLAPSED_SIZE = 44; // harus sama dengan height panel di CSS
const VIEWPORT_GUTTER = 24; // 12px kiri + 12px kanan

function initFloatingNavbar(root) {
    const shell = root.querySelector("[data-navbar-shell]") || root;
    const panel = root.querySelector(".floating-navbar__panel");
    const brand = root.querySelector("[data-navbar-brand]");

    if (!panel || !brand) return;

    const threshold = Number(root.dataset.scrollThreshold || 40);
    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    const getScrollY = () =>
        Math.max(window.scrollY || 0, document.documentElement.scrollTop || 0);

    let scrolled = getScrollY() > threshold;
    let hovering = false; // pointer / fokus sedang berada di navbar
    let pinned = false; // dikunci terbuka lewat klik logo
    let expandedWidth = 0;
    let resizeFrame = null;

    const isExpanded = () => !scrolled || hovering || pinned;

    /* ---------- ukuran ---------- */

    /** Lebar alami (expanded) panel, tanpa memicu transisi. */
    function measureExpandedWidth() {
        const prevTransition = panel.style.transition;
        const prevWidth = panel.style.width;

        panel.style.transition = "none";
        panel.style.width = "max-content";

        const width = Math.ceil(panel.getBoundingClientRect().width);

        panel.style.width = prevWidth;
        // paksa reflow sebelum transisi dikembalikan
        void panel.offsetWidth;
        panel.style.transition = prevTransition;

        return Math.min(width, window.innerWidth - VIEWPORT_GUTTER);
    }

    function remeasure() {
        expandedWidth = measureExpandedWidth();
        render();
    }

    /* ---------- render ---------- */

    function render() {
        const expanded = isExpanded();

        root.dataset.scrolled = String(scrolled);
        root.dataset.collapsed = String(!expanded);

        panel.style.width = expanded
            ? `${expandedWidth}px`
            : `${COLLAPSED_SIZE}px`;

        brand.setAttribute("aria-expanded", String(expanded));

    }

    /* ---------- scroll ---------- */

    function handleScroll() {
        const nextScrolled = getScrollY() > threshold;
        if (nextScrolled === scrolled) return; // abaikan scroll yang tidak mengubah state

        scrolled = nextScrolled;

        if (!scrolled) {
            // kembali ke atas: selalu pill penuh
            pinned = false;
        } else {
            // baru mulai scroll: kalau pointer tidak di navbar, menyusut
        }

        render();
    }

    window.addEventListener("scroll", handleScroll, { passive: true });

    /* ---------- hover (hanya mouse/pen) ---------- */

    shell.addEventListener("pointerenter", (event) => {
        if (event.pointerType === "touch") return;
        hovering = true;
        render();
    });

    shell.addEventListener("pointerleave", (event) => {
        if (event.pointerType === "touch") return;
        hovering = false;
        render();
    });

    /* ---------- fokus keyboard ---------- */

    shell.addEventListener("focusin", (event) => {
        if (event.target.matches(":focus-visible")) {
            hovering = true;
            render();
        }
    });

    shell.addEventListener("focusout", (event) => {
        if (!shell.contains(event.relatedTarget)) {
            hovering = false;
            render();
        }
    });

    /* ---------- klik logo: pin / unpin ---------- */

    brand.addEventListener("click", (event) => {
        if (!scrolled) return; // di atas halaman: link "#top" bekerja normal

        event.preventDefault();
        pinned = !pinned;
        render();
    });

    /* ---------- link navigasi ---------- */

    root.querySelectorAll("[data-navbar-link]").forEach((link) => {
        link.addEventListener("click", () => {
            pinned = false;
            hovering = false;
            render();
        });
    });

    /* ---------- klik di luar & Escape ---------- */

    document.addEventListener("pointerdown", (event) => {
        if (shell.contains(event.target)) return;

        if (pinned) {
            pinned = false;
            render();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;

        if (pinned || hovering) {
            pinned = false;
            hovering = false;
            if (shell.contains(document.activeElement)) document.activeElement.blur();
            render();
        }
    });

    /* ---------- resize ---------- */

    window.addEventListener("resize", () => {
        cancelAnimationFrame(resizeFrame);
        resizeFrame = requestAnimationFrame(remeasure);
    });

    /* ---------- scrollspy ---------- */

    const tabbar = document.querySelector("[data-floating-tabbar]");
    const links = [
        ...root.querySelectorAll("[data-navbar-link]"),
        ...(tabbar ? tabbar.querySelectorAll("[data-navbar-link]") : []),
    ];
    const sections = new Map(); // id -> [links]

    links.forEach((link) => {
        const hash = link.getAttribute("href") || "";
        if (!hash.startsWith("#") || hash.length < 2) return;
        const id = hash.slice(1);
        if (!sections.has(id)) sections.set(id, []);
        sections.get(id).push(link);
    });

    function setActive(id) {
        links.forEach((link) => {
            const active = (sections.get(id) || []).includes(link);
            link.classList.toggle("is-active", active);
            if (active) link.setAttribute("aria-current", "true");
            else link.removeAttribute("aria-current");
        });
    }

    if ("IntersectionObserver" in window && sections.size) {
        const visible = new Set();

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) visible.add(entry.target.id);
                    else visible.delete(entry.target.id);
                });

                // pilih section pertama (urutan dokumen) yang sedang di zona tengah layar
                const current = [...sections.keys()].find((id) => visible.has(id));
                setActive(current || null);
            },
            { rootMargin: "-40% 0px -55% 0px" }
        );

        sections.forEach((_, id) => {
            const el = document.getElementById(id);
            if (el) observer.observe(el);
        });
    }

    /* ---------- init ---------- */

    // Pada load pertama, jangan animasikan dari ukuran default.
    const initialTransition = panel.style.transition;
    panel.style.transition = "none";

    remeasure();

    requestAnimationFrame(() => {
        void panel.offsetWidth;
        panel.style.transition = initialTransition;
    });

    // Font web / gambar bisa mengubah lebar alami setelah load.
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(remeasure);
    }
    window.addEventListener("load", remeasure, { once: true });

    if (reduceMotion) root.dataset.reducedMotion = "true";
}

function bootFloatingNavbar() {
    document.querySelectorAll("[data-floating-navbar]").forEach(initFloatingNavbar);
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bootFloatingNavbar, { once: true });
} else {
    bootFloatingNavbar();
}