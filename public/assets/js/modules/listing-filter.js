/**
 * ListingFilter — category filter buttons + sort select.
 * Uses .active class (Maison Eden toolbar convention).
 * Updates URL via History API, re-fetches grid on state change.
 */
const ListingFilter = {

    _grid: null,

    init() {
        this._grid = document.getElementById('sc-product-grid');
        if (!this._grid) return;

        // Category filter buttons
        document.addEventListener('click', e => {
            const btn = e.target.closest('[data-filter-cat]');
            if (!btn) return;
            e.preventDefault();
            const cat = btn.dataset.filterCat;
            this._applyFilter({ cat: cat === 'all' ? null : cat });
        });

        // Sort select
        const sortSelect = document.querySelector('[data-sort-select]');
        if (sortSelect) {
            sortSelect.addEventListener('change', () => {
                this._applyFilter({ sort: sortSelect.value });
            });
        }

        window.addEventListener('popstate', () => {
            this._fetchGrid(new URLSearchParams(window.location.search));
        });
    },

    _applyFilter(params) {
        const url = new URL(window.location.href);
        Object.entries(params).forEach(([k, v]) => {
            if (v) url.searchParams.set(k, v);
            else url.searchParams.delete(k);
        });
        history.pushState({}, '', url.toString());
        this._syncButtons(url.searchParams.get('cat'));
        this._fetchGrid(url.searchParams);
    },

    async _fetchGrid(params) {
        if (!this._grid) return;
        this._grid.style.opacity = '0.5';
        this._grid.style.pointerEvents = 'none';
        try {
            const url = new URL(window.location.pathname, window.location.origin);
            params.forEach((v, k) => url.searchParams.set(k, v));
            url.searchParams.set('_partial', 'grid');
            const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (res.ok) this._grid.innerHTML = await res.text();
        } catch {
            // silent — full page still works
        } finally {
            this._grid.style.opacity = '';
            this._grid.style.pointerEvents = '';
        }
    },

    _syncButtons(activeCat) {
        document.querySelectorAll('[data-filter-cat]').forEach(btn => {
            const isActive = activeCat
                ? btn.dataset.filterCat === activeCat
                : btn.dataset.filterCat === 'all';
            btn.classList.toggle('active', isActive);
        });
    },
};

export default ListingFilter;
