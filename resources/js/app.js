import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Logika modal (kunci scroll + perpindahan fokus keyboard) dipisah dari Blade
// supaya x-data di component tetap kecil.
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

Alpine.start();