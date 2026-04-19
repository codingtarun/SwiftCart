/**
 * Quantity — handles +/- buttons for quantity inputs.
 *
 * Works on:
 *   - Product detail page (product-info__qty)
 *   - Cart page (cart-table__qty)
 *
 * HTML:
 *   <button class="qty-btn" data-qty="-">−</button>
 *   <input type="number" class="qty-input" value="1" min="1" max="99">
 *   <button class="qty-btn" data-qty="+">+</button>
 */
const Quantity = {

    init() {
        document.addEventListener('click', e => {
            const btn = e.target.closest('.qty-btn, [data-qty]');
            if (!btn) return;

            e.preventDefault();

            const container = btn.closest('.product-info__qty') || btn.parentElement;
            const input     = container?.querySelector('.qty-input, input[type="number"]');
            if (!input) return;

            const min     = parseInt(input.min, 10) || 1;
            const max     = parseInt(input.max, 10) || 99;
            const current = parseInt(input.value, 10) || 1;
            const dir     = btn.dataset.qty || (btn.textContent.trim() === '+' ? '+' : '-');

            let next;
            if (dir === '+') {
                next = Math.min(current + 1, max);
            } else {
                next = Math.max(current - 1, min);
            }

            if (next !== current) {
                input.value = next;
                input.dispatchEvent(new Event('change', { bubbles: true }));

                // Subtle scale feedback on the button
                btn.style.transform = 'scale(0.85)';
                setTimeout(() => { btn.style.transform = ''; }, 120);
            }
        });

        // Clamp on manual input
        document.addEventListener('change', e => {
            if (!e.target.matches('.qty-input, .product-info__qty input[type="number"]')) return;

            const input = e.target;
            const min   = parseInt(input.min, 10) || 1;
            const max   = parseInt(input.max, 10) || 99;
            let val     = parseInt(input.value, 10);

            if (isNaN(val) || val < min) val = min;
            if (val > max) val = max;
            input.value = val;
        });
    },
};

export default Quantity;
