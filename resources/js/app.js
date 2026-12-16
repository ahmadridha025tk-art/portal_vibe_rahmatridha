import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('heroSlider', (count) => ({
        active: 0,
        total: count,
        timer: null,
        init() {
            if (this.total > 1) this.start();
        },
        start() {
            this.stop();
            this.timer = setInterval(() => this.next(false), 5500);
        },
        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },
        next(restart = true) {
            this.active = (this.active + 1) % this.total;
            if (restart) this.start();
        },
        previous() {
            this.active = (this.active - 1 + this.total) % this.total;
            this.start();
        },
        go(index) {
            this.active = index;
            this.start();
        },
    }));
});

Alpine.start();
