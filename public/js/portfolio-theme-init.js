/* Run before CSS to prevent a flash of the wrong theme. */
(() => {
    const storageKey = 'portfolio-dark';
    const root = document.documentElement;

    function preferredTheme() {
        try {
            const stored = localStorage.getItem(storageKey);
            if (stored === 'true' || stored === 'false') return stored === 'true';
        } catch {
            // Storage can be disabled by the browser.
        }

        return window.matchMedia('(prefers-color-scheme: dark)').matches;
    }

    function apply(dark) {
        root.classList.toggle('dark', dark);
    }

    apply(preferredTheme());

    window.portfolioTheme = Object.freeze({
        get dark() {
            return root.classList.contains('dark');
        },
        set(dark) {
            apply(dark);
            try {
                localStorage.setItem(storageKey, String(dark));
            } catch {
                // Theme remains functional without persistence.
            }
        },
    });
})();
