/**
 * SwiftCart Admin JS
 *
 * Handles the navigation popover — toggle and search filtering.
 */

const AdminNav = {

    btn:      null,
    popover:  null,
    backdrop: null,
    search:   null,

    init() {
        this.btn      = document.getElementById('sc-menu-btn');
        this.popover  = document.getElementById('sc-nav-popover');
        this.backdrop = document.getElementById('sc-nav-backdrop');
        this.search   = document.getElementById('sc-nav-search');

        if (!this.btn || !this.popover || !this.backdrop) return;

        // Button click — toggle open/closed
        this.btn.addEventListener('click', () => this.toggle());

        // Backdrop click — close
        this.backdrop.addEventListener('click', () => this.close());

        // Escape key — close
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && this.isOpen()) this.close();
        });

        // Search — filter grid items by label
        if (this.search) {
            this.search.addEventListener('input', () => {
                this.filterItems(this.search.value.trim().toLowerCase());
            });
        }
    },

    isOpen() {
        return this.popover.classList.contains('is-open');
    },

    toggle() {
        this.isOpen() ? this.close() : this.open();
    },

    open() {
        this.popover.classList.add('is-open');
        this.backdrop.classList.add('is-open');
        this.btn.classList.add('is-open');
        this.btn.setAttribute('aria-expanded', 'true');

        // Focus the search input so user can type immediately
        if (this.search) {
            setTimeout(() => this.search.focus(), 160); // after animation
        }
    },

    close() {
        this.popover.classList.remove('is-open');
        this.backdrop.classList.remove('is-open');
        this.btn.classList.remove('is-open');
        this.btn.setAttribute('aria-expanded', 'false');

        // Reset search when closing
        if (this.search) {
            this.search.value = '';
            this.filterItems('');
        }
    },

    // Show only items whose data-label matches the query
    filterItems(query) {
        const items = this.popover.querySelectorAll('.sc-nav-item');
        items.forEach(item => {
            const label = (item.dataset.label ?? '').toLowerCase();
            item.style.display = (!query || label.includes(query)) ? '' : 'none';
        });
    },
};

document.addEventListener('DOMContentLoaded', () => AdminNav.init());


/**
 * Dark / light mode toggle.
 *
 * HOW IT WORKS:
 *  - Toggling adds/removes data-theme="dark" on <html>.
 *  - All CSS variables swap automatically — no class hunting, no JS color logic.
 *  - Preference is saved to localStorage so it persists across page loads.
 *  - On load we restore the saved preference before first paint to avoid a flash.
 */

const ThemeToggle = {

    KEY: 'sc-theme',

    init() {
        // Restore saved preference immediately (runs before DOM paint)
        this.apply(localStorage.getItem(this.KEY) ?? 'light');

        const btn = document.getElementById('sc-theme-toggle');
        if (!btn) return;

        btn.addEventListener('click', () => {
            const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            this.apply(next);
            localStorage.setItem(this.KEY, next);
        });
    },

    apply(theme) {
        document.documentElement.dataset.theme = theme;
    },
};

// Run immediately (before DOMContentLoaded) so there's no light-flash on dark mode
ThemeToggle.apply(localStorage.getItem(ThemeToggle.KEY) ?? 'light');

document.addEventListener('DOMContentLoaded', () => ThemeToggle.init());


/**
 * Charts — dynamically import and initialise after DOM is ready.
 * Using dynamic import so the chart code only loads on pages that need it.
 */
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('[data-chart]')) {
        import('/assets/js/charts.js').then(m => m.default.init());
    }
});
