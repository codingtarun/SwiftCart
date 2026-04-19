/**
 * ListingFilter — tag filter pills + sort select on the products listing page.
 *
 * Responds to [data-filter-tag] clicks and [data-sort-select] changes.
 * Updates the URL via History API (no full reload), then re-fetches the grid.
 */
const ListingFilter = {

    _grid: null,

    init() {
        this._grid = document.getElementById('sc-product-grid');
        if (!this._grid) return;

        // Tag pill clicks
        document.addEventListener('click', e => {
            const pill = e.target.closest('[data-filter-tag]');
            if (!pill) return;
            e.preventDefault();

            const tag = pill.dataset.filterTag;
            this._applyFilter({ tag: tag === 'all' ? null : tag });
        });

        // Sort select change
        const sortSelect = document.querySelector('[data-sort-select]');
        if (sortSelect) {
            sortSelect.addEventListener('change', () => {
                this._applyFilter({ sort: sortSelect.value });
            });
        }

        // Browser back / forward
        window.addEventListener('popstate', () => {
            this._fetchGrid(new URLSearchParams(window.location.search));
        });
    },

    _applyFilter(params) {
        const url = new URL(window.location.href);

        Object.entries(params).forEach(([key, value]) => {
            if (value) url.searchParams.set(key, value);
            else url.searchParams.delete(key);
        });

        history.pushState({}, '', url.toString());
        this._fetchGrid(url.searchParams);
        this._syncPills(url.searchParams.get('tag'));
    },

    async _fetchGrid(params) {
        if (!this._grid) return;

        this._grid.style.opacity = '0.5';
        this._grid.style.pointerEvents = 'none';

        try {
            const url = new URL(window.location.pathname, window.location.origin);
            params.forEach((v, k) => url.searchParams.set(k, v));
            url.searchParams.set('_partial', 'grid');

            const res = await fetch(url.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (res.ok) {
                const html = await res.text();
                this._grid.innerHTML = html;
            }
        } catch {
            // Silently ignore — full page still works
        } finally {
            this._grid.style.opacity = '';
            this._grid.style.pointerEvents = '';
        }
    },

    _syncPills(activeTag) {
        document.querySelectorAll('[data-filter-tag]').forEach(pill => {
            const tag = pill.dataset.filterTag;
            const isActive = activeTag
                ? tag === activeTag
                : tag === 'all';
            pill.classList.toggle('is-active', isActive);
            pill.setAttribute('aria-current', isActive ? 'true' : 'false');
        });
    },
};

export default ListingFilter;
