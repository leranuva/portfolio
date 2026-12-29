import './bootstrap';
import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import { registerPortfolioNavigation } from './portfolio/navigation';
import { registerPortfolioProjects } from './portfolio/projects';

// Livewire.start() registers its bundled Alpine plugins, including persist and intersect.
Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        if (window.portfolioTheme) {
            window.portfolioTheme.set(this.dark);
        } else {
            document.documentElement.classList.toggle('dark', this.dark);
        }
    },
});

registerPortfolioNavigation(Alpine);
registerPortfolioProjects(Alpine);
Livewire.start();
