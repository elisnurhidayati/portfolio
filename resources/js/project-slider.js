export default function projectSlider(total, intervalMs = 1500) {
    return {
        active: 0,
        total: Number(total) || 0,
        intervalMs: Number(intervalMs) || 1500,
        timer: null,

        init() {
            this.startAutoplay();
        },

        startAutoplay() {
            this.stopAutoplay();
            if (this.total <= 1) return;

            this.timer = setInterval(() => {
                this.next();
            }, this.intervalMs);
        },

        stopAutoplay() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },

        restartAutoplay() {
            this.startAutoplay();
        },

        prev() {
            if (!this.total) return;
            this.active = (this.active - 1 + this.total) % this.total;
            this.restartAutoplay();
        },

        next() {
            if (!this.total) return;
            this.active = (this.active + 1) % this.total;
        },

        goTo(index) {
            if (!this.total) return;
            this.active = Math.max(0, Math.min(Number(index), this.total - 1));
            this.restartAutoplay();
        },
    };
}