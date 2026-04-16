/**
 * Cart — add to cart, cart drawer, count badge
 * Reads data-* attributes from PHP-rendered buttons.
 */
const Cart = {

    _drawer: null,

    init() {
        this._drawer = document.getElementById('sc-cart-drawer');

        // Event delegation — single listener handles all cards, including AJAX-loaded ones
        document.addEventListener('click', e => {
            // Add to cart
            const addBtn = e.target.closest('[data-add-to-cart]');
            if (addBtn) {
                e.preventDefault();
                this._addItem(addBtn);
                return;
            }

            // Remove from cart
            const removeBtn = e.target.closest('[data-remove-from-cart]');
            if (removeBtn) {
                e.preventDefault();
                this._removeItem(removeBtn);
                return;
            }

            // Wishlist
            const wishBtn = e.target.closest('[data-wishlist]');
            if (wishBtn) {
                e.preventDefault();
                this._toggleWishlist(wishBtn);
                return;
            }

            // Close drawer via overlay or close button
            if (e.target.closest('[data-close-drawer]') ||
                (this._drawer && e.target === this._drawer)) {
                this._closeDrawer();
            }
        });

        // Close drawer on Escape
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && this._drawer?.classList.contains('is-open')) {
                this._closeDrawer();
            }
        });
    },

    async _addItem(btn) {
        const productId = btn.dataset.addToCart;
        const name      = btn.dataset.productName ?? 'Item';

        // Disable while loading
        const originalText = btn.textContent.trim();
        btn.disabled    = true;
        btn.textContent = 'Adding…';

        try {
            const res = await fetch('/api/cart/add', {
                method:  'POST',
                headers: {
                    'Content-Type':  'application/json',
                    'X-CSRF-Token':  window.SwiftCart?.csrf() ?? '',
                    'Accept':        'application/json',
                },
                body: JSON.stringify({ product_id: productId, qty: 1 }),
            });

            const data = await res.json();

            if (data.success) {
                this._updateCount(data.data?.cart_count ?? 0);
                if (data.data?.cart_html) this._openDrawer(data.data.cart_html);
                window.SwiftCart?.Toast.show(`${name} added to cart`, 'success');
            } else {
                window.SwiftCart?.Toast.show(data.message ?? 'Could not add item', 'error');
            }

        } catch {
            window.SwiftCart?.Toast.show('Connection error. Please try again.', 'error');
        } finally {
            btn.disabled    = false;
            btn.textContent = originalText;
        }
    },

    async _removeItem(btn) {
        const productId = btn.dataset.removeFromCart;

        btn.disabled = true;

        try {
            const res = await fetch('/api/cart/remove', {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': window.SwiftCart?.csrf() ?? '',
                    'Accept':       'application/json',
                },
                body: JSON.stringify({ product_id: productId }),
            });

            const data = await res.json();

            if (data.success) {
                this._updateCount(data.data?.cart_count ?? 0);
                if (data.data?.cart_html && this._drawer) {
                    this._drawer.querySelector('[data-cart-items]').innerHTML = data.data.cart_html;
                }
            } else {
                window.SwiftCart?.Toast.show(data.message ?? 'Could not remove item', 'error');
            }

        } catch {
            window.SwiftCart?.Toast.show('Connection error. Please try again.', 'error');
        } finally {
            btn.disabled = false;
        }
    },

    _toggleWishlist(btn) {
        const productId = btn.dataset.wishlist;
        const isActive  = btn.classList.contains('is-active');

        // Optimistic UI
        btn.classList.toggle('is-active');

        fetch('/api/wishlist/toggle', {
            method:  'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': window.SwiftCart?.csrf() ?? '',
                'Accept':       'application/json',
            },
            body: JSON.stringify({ product_id: productId }),
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                // Revert on failure
                btn.classList.toggle('is-active');
                window.SwiftCart?.Toast.show(data.message ?? 'Could not update wishlist', 'error');
            } else {
                const msg = data.data?.added ? 'Added to wishlist' : 'Removed from wishlist';
                window.SwiftCart?.Toast.show(msg, 'success');
            }
        })
        .catch(() => {
            btn.classList.toggle('is-active'); // revert
        });
    },

    _updateCount(count) {
        document.querySelectorAll('[data-cart-count]')
            .forEach(el => {
                el.textContent = count;
                el.hidden = count === 0;
            });
    },

    _openDrawer(html) {
        if (!this._drawer) return;
        const items = this._drawer.querySelector('[data-cart-items]');
        if (items) items.innerHTML = html;
        this._drawer.classList.add('is-open');
        document.body.classList.add('drawer-open');
        this._drawer.setAttribute('aria-hidden', 'false');
    },

    _closeDrawer() {
        if (!this._drawer) return;
        this._drawer.classList.remove('is-open');
        document.body.classList.remove('drawer-open');
        this._drawer.setAttribute('aria-hidden', 'true');
    },
};

export default Cart;
