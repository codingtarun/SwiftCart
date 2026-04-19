/**
 * PdpSelectors — swatch (colour) and size selection on the PDP.
 * Uses .active class (Maison Eden convention).
 */
const PdpSelectors = {

    init() {
        if (!document.querySelector('[data-pdp-option]')) return;

        document.addEventListener('click', e => {
            const swatch = e.target.closest('[data-swatch]');
            if (swatch) {
                this._activate(swatch, '[data-swatch]');
                return;
            }
            const sizeBtn = e.target.closest('.size-btn');
            if (sizeBtn && sizeBtn.closest('[data-pdp-option="size"]')) {
                this._activate(sizeBtn, '.size-btn');
            }
        });

        // Keyboard: Enter/Space on swatches
        document.addEventListener('keydown', e => {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            const swatch = e.target.closest('[data-swatch]');
            if (swatch) { e.preventDefault(); this._activate(swatch, '[data-swatch]'); }
        });

        // Quantity +/- on PDP
        document.addEventListener('click', e => {
            const inc = e.target.closest('[data-qty-inc]');
            const dec = e.target.closest('[data-qty-dec]');
            if (!inc && !dec) return;

            const valEl = document.querySelector('[data-qty-val]');
            if (!valEl) return;
            let qty = parseInt(valEl.textContent, 10) || 1;
            if (inc) qty = Math.min(99, qty + 1);
            if (dec) qty = Math.max(1, qty - 1);
            valEl.textContent = qty;

            // Update price shown in add button
            const addBtn = document.querySelector('.pdp-add-btn');
            if (addBtn) {
                const base = parseFloat(addBtn.dataset.productPrice || 0);
                const priceSpan = addBtn.querySelector('span:last-child');
                if (priceSpan && base) {
                    const currency = addBtn.dataset.productCurrency || '';
                    priceSpan.textContent = `${currency} ${(base * qty).toFixed(0)}`;
                }
            }
        });
    },

    _activate(active, selector) {
        const group = active.closest('[data-pdp-option]');
        if (!group) return;
        group.querySelectorAll(selector).forEach(el => {
            el.classList.toggle('active', el === active);
        });
    },
};

export default PdpSelectors;
