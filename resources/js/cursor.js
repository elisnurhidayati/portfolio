const el = document.getElementById('glow');
const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (el && canHover && !reduce) {
    let x = -200, y = -200, tx = -200, ty = -200, s = 1, ts = 1;

    document.addEventListener('mousemove', (e) => {
        tx = e.clientX;
        ty = e.clientY;
        el.style.opacity = '1';
        ts = e.target.closest?.('a, button, input, textarea, label') ? 1.9 : 1;
    });
    document.addEventListener('mouseleave', () => { el.style.opacity = '0'; });

    const tick = () => {
        x += (tx - x) * 0.14;
        y += (ty - y) * 0.14;
        s += (ts - s) * 0.15;
        el.style.transform = `translate3d(${x - 28}px, ${y - 28}px, 0) scale(${s})`;
        requestAnimationFrame(tick);
    };
    tick();
}