/**
 * Search — toggleable search bar + live results via /api/search
 * Reads: #search-toggle, #search-close, #site-search, #search-input, #search-results
 */
const Search = {

    _bar:     null,
    _input:   null,
    _results: null,

    init() {
        this._bar     = document.getElementById('site-search');
        this._input   = document.getElementById('search-input');
        this._results = document.getElementById('search-results');

        if (!this._bar) return;

        document.getElementById('search-toggle')?.addEventListener('click', () => this.open());
        document.getElementById('search-close')?.addEventListener('click',  () => this.close());

        // Close on Escape
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && this._isOpen()) this.close();
        });

        // Live search — debounced 300ms
        this._input?.addEventListener('input', this._debounce(e => {
            this._query(e.target.value.trim());
        }, 300));

        // Close if user clicks outside
        document.addEventListener('click', e => {
            if (this._isOpen() && !this._bar.contains(e.target) &&
                !e.target.closest('#search-toggle')) {
                this.close();
            }
        });
    },

    open() {
        this._bar.setAttribute('aria-hidden', 'false');
        this._bar.classList.add('is-open');
        document.body.classList.add('search-open');
        // Small delay so CSS transition plays before focus
        setTimeout(() => this._input?.focus(), 50);
    },

    close() {
        this._bar.setAttribute('aria-hidden', 'true');
        this._bar.classList.remove('is-open');
        document.body.classList.remove('search-open');
        this._clearResults();
        if (this._input) this._input.value = '';
    },

    async _query(term) {
        if (term.length < 2) {
            this._clearResults();
            return;
        }

        try {
            const res  = await fetch(`/api/search?q=${encodeURIComponent(term)}`, {
                headers: { 'Accept': 'application/json' },
            });

            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            const data = await res.json();

            if (data.success && data.data?.products?.length) {
                this._renderResults(data.data.products);
            } else {
                this._renderEmpty(term);
            }
        } catch {
            // Silent fail — don't disrupt the user
            this._clearResults();
        }
    },

    _renderResults(products) {
        const html = products.map(p => `
            <a href="/product/${this._escape(p.slug)}" class="search-result">
                <div class="search-result__img">
                    ${p.image
                        ? `<img src="${this._escape(p.image)}" alt="" width="40" height="40" loading="lazy">`
                        : '<svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1" opacity=".3"><rect x="6" y="6" width="28" height="28" rx="4"/><circle cx="16" cy="16" r="4"/><path d="M6 28l8-8 6 6 4-4 10 8"/></svg>'
                    }
                </div>
                <div class="search-result__info">
                    <span class="search-result__name">${this._escape(p.name)}</span>
                    <span class="search-result__price">${this._escape(p.price_formatted ?? '')}</span>
                </div>
            </a>
        `).join('');

        this._results.innerHTML = html;
        this._results.hidden = false;
    },

    _renderEmpty(term) {
        this._results.innerHTML = `
            <p class="search-empty">No results for "<strong>${this._escape(term)}</strong>"</p>
        `;
        this._results.hidden = false;
    },

    _clearResults() {
        if (this._results) {
            this._results.hidden = true;
            this._results.innerHTML = '';
        }
    },

    _isOpen() {
        return this._bar?.classList.contains('is-open') ?? false;
    },

    _debounce(fn, delay) {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => fn(...args), delay);
        };
    },

    _escape(str) {
        const d = document.createElement('div');
        d.textContent = String(str);
        return d.innerHTML;
    },
};

export default Search;
