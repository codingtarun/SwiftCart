/**
 * PdpSelectors — swatch (colour) and size button selection on the PDP.
 *
 * Reads [data-swatch] and [data-size] buttons inside [data-pdp-option].
 * Updates aria-pressed states and a visible label ([data-selected-color]).
 */
const PdpSelectors = {

    init() {
        if (!document.querySelector('[data-pdp-option]')) return;

        document.addEventListener('click', e => {
            const swatch = e.target.closest('[data-swatch]');
            if (swatch) {
                this._selectOption(swatch, '[data-swatch]');
                const label = document.querySelector('[data-selected-color]');
                if (label) label.textContent = swatch.dataset.swatch;
                return;
            }

            const sizeBtn = e.target.closest('[data-size]');
            if (sizeBtn) {
                this._selectOption(sizeBtn, '[data-size]');
            }
        });
    },

    _selectOption(active, selector) {
        const group = active.closest('[data-pdp-option]');
        if (!group) return;

        group.querySelectorAll(selector).forEach(btn => {
            const isActive = btn === active;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
    },
};

export default PdpSelectors;
