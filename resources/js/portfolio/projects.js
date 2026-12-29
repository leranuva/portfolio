export function registerPortfolioProjects(Alpine) {
    Alpine.data('portfolioProjects', () => ({
        init() {
            this.$root.dataset.enhanced = 'true';
            this.select('all');
        },

        filterEvents: {
            ['@click'](event) {
                const button = event.target.closest('button[data-filter]');
                if (button && this.$root.contains(button)) {
                    this.select(button.dataset.filter);
                }
            },
        },

        select(filter) {
            let count = 0;
            for (const card of this.$root.querySelectorAll('[data-project-category]')) {
                const matches = filter === 'all' || card.dataset.projectCategory === filter;
                card.hidden = !matches;
                if (matches) count++;
            }
            for (const button of this.$root.querySelectorAll('button[data-filter]')) {
                button.setAttribute('aria-pressed', String(button.dataset.filter === filter));
            }
            const status = this.$root.querySelector('[data-filter-status]');
            if (status) {
                const { empty, single, count: plural } = this.$root.dataset;
                status.textContent = count === 0 ? empty : count === 1 ? single : plural.replace(':count', String(count));
            }
        },
    }));
}
