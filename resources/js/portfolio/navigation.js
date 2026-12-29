export function registerPortfolioNavigation(Alpine) {
    Alpine.data('portfolioNavigation', () => ({
        open: false,

        init() {
            this.$el.dataset.enhanced = 'true';
        },

        rootAttributes: {
            [':data-open']() {
                return String(this.open);
            },
            ['@keydown.escape']() {
                if (this.open) {
                    this.close();
                    this.$refs.menuToggle.focus();
                }
            },
        },

        toggleAttributes: {
            [':aria-expanded']() {
                return String(this.open);
            },
            ['@click']() {
                this.open = !this.open;
            },
        },

        close() {
            this.open = false;
        },
    }));

    Alpine.data('portfolioThemeToggle', () => ({
        attributes: {
            [':aria-pressed']() {
                return String(this.$store.theme.dark);
            },
            ['@click']() {
                this.$store.theme.toggle();
            },
        },
    }));
}
