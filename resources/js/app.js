import Alpine from 'alpinejs';

window.Alpine = Alpine;


Alpine.data('modal', (show = false, focusable = false) => ({
    show,

    init() {
        this.$watch('show', (value) => {
            document.body.classList.toggle('overflow-y-hidden', value);

            if (value && focusable) {
                setTimeout(() => this.focusables()[0]?.focus(), 100);
            }
        });
    },

    focusables() {
        const selector = "a, button, input:not([type='hidden']), textarea, select, details, [tabindex]:not([tabindex='-1'])";

        return [...this.$el.querySelectorAll(selector)].filter((el) => !el.hasAttribute('disabled'));
    },

    focusNext() {
        const items = this.focusables();
        const index = items.indexOf(document.activeElement);

        items[(index + 1) % items.length]?.focus();
    },

    focusPrev() {
        const items = this.focusables();
        const index = items.indexOf(document.activeElement);

        items[(index - 1 + items.length) % items.length]?.focus();
    },
}));


Alpine.data('coverflow', (total, autoplay = false, layout = 'flat') => ({
    total,
    active: 0,
    previous: 0,
    layout,
    autoplay: autoplay && total > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    timer: null,
    touchX: 0,

    init() {
        this.resume();
    },

    move(index) {
        this.previous = this.active;
        this.active = index;
    },

    next() {
        this.move((this.active + 1) % this.total);
    },

    prev() {
        this.move((this.active - 1 + this.total) % this.total);
    },

    go(index) {
        this.move(index);
    },

    pause() {
        clearInterval(this.timer);
    },

    resume() {
        this.pause();

        if (this.autoplay) {
            this.timer = setInterval(() => this.next(), 5000);
        }
    },

    touchStart(event) {
        this.touchX = event.changedTouches[0].clientX;
    },

    touchEnd(event) {
        const distance = event.changedTouches[0].clientX - this.touchX;

        if (Math.abs(distance) > 50) {
            distance < 0 ? this.next() : this.prev();
        }
    },

    positionAt(index, active) {
        const position = (index - active + this.total) % this.total;

        return position > this.total / 2 ? position - this.total : position;
    },

    offset(index) {
        return this.positionAt(index, this.active);
    },

    cardStyle(index) {
        const position = this.offset(index);
        const distance = Math.abs(position);

        // 1. LOGIKA KHUSUS GALERI (EFEK KIPAS)
        if (this.layout === 'fan') {
            if (distance > 2) {
                return { opacity: 0, 'z-index': 0, transform: 'scale(0.5) translateY(100px)' };
            }

            const rotate = position * 15;
            const translateX = position * 60;
            const translateY = distance * 15;
            const scale = [1, 0.85, 0.7][distance] || 0.7;

            return {
                transform: `translateX(${translateX}%) translateY(${translateY}%) rotate(${rotate}deg) scale(${scale})`,
                opacity: 1,
                'z-index': 10 - distance,
                'pointer-events': distance <= 1 ? 'auto' : 'none',
                transition: 'transform 500ms cubic-bezier(0.25,1,0.5,1), opacity 500ms ease',
            };
        }

        // 2. LOGIKA KHUSUS LAYANAN (TANPA BLUR, JARAK RENGGANG)
        const scale = [1, 0.85, 0.7][Math.min(distance, 2)] || 0.5;
        const jumped = Math.abs(position - this.positionAt(index, this.previous)) > 1;

        return {
            transform: `translateX(${position * 84.5}%) scale(${scale})`,
            opacity: distance === 0 ? 1 : distance === 1 ? 0.55 : 0,
            'z-index': 10 - distance,
            'pointer-events': distance <= 1 ? 'auto' : 'none',
            transition: jumped ? 'none' : 'transform 500ms ease, opacity 500ms ease',
        };
    },
}));


// Kotak unggah foto: klik "Telusuri" atau tarik-lepas file, dengan pratinjau.
Alpine.data('fileUpload', (current = null) => ({
    preview: current,
    dragging: false,

    pick(event) {
        const file = event.target.files[0];

        if (file) {
            this.preview = URL.createObjectURL(file);
        }
    },

    drop(event) {
        this.dragging = false;
        const files = event.dataTransfer.files;

        if (files.length && files[0].type.startsWith('image/')) {
            this.$refs.input.files = files;
            this.preview = URL.createObjectURL(files[0]);
        }
    },
}));


Alpine.data('siteHeader', () => ({
    open: false,
    scrolled: window.scrollY > 40,

    get solid() {
        return this.scrolled || this.open;
    },

    update() {
        this.scrolled = window.scrollY > 40;
    },
}));

Alpine.start();