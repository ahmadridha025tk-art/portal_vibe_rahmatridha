import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('heroSlider', (count = 1) => ({
    active: 0,
    count: Math.max(1, Number(count) || 1),

    next() {
        this.active = (this.active + 1) % this.count;
    },

    previous() {
        this.active = (this.active - 1 + this.count) % this.count;
    },

    go(index) {
        this.active = Number(index);
    },
}));

Alpine.start();
