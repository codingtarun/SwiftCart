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

            // Open cart drawer via header cart button
            const openCart = e.target.closest('[data-open-cart]');
            if (openCart) {
                e.preventDefault();
                this._openDrawer(this._drawer?.querySelector('[data-cart-items]')?.innerHTML ?? '');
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

        // Show spinner
        btn.classList.add('btn--loading');
        btn.disabled = true;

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
                window.SwiftCart?.Toast.success(`${name} added to cart`);
            } else {
                window.SwiftCart?.Toast.error(data.message ?? 'Could not add item');
            }

        } catch {
            window.SwiftCart?.Toast.error('Connection error. Please try again.');
        } finally {
            btn.classList.remove('btn--loading');
            btn.disabled = false;
        }
    },

    async _removeItem(btn) {
        const productId = btn.dataset.removeFromCart;
        const name      = btn.dataset.productName ?? 'Item';

        // Confirm before removing
        const confirmed = await window.SwiftCart?.Modal.confirm({
            title:   'Remove from cart?',
            body:    `"${name}" will be removed from your cart.`,
            icon:    'danger',
            confirm: 'Remove',
            cancel:  'Keep',
            danger:  true,
        });
        if (!confirmed) return;

        btn.disabled = true;

        // Optimistic remove — hide row immediately
        const row = btn.closest('[data-cart-row]');
        if (row) row.style.opacity = '0.3';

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
                // Show Undo toast
                window.SwiftCart?.Toast.info(`${name} removed`, 4000, {
                    label: 'Undo',
                    fn: () => {
                        // Re-add item when Undo is tapped
                        fetch('/api/cart/add', {
                            method:  'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-Token': window.SwiftCart?.csrf() ?? '',
                            },
                            body: JSON.stringify({ product_id: productId, qty: 1 }),
                        })
                        .then(r => r.json())
                        .then(d => {
                            if (d.success) {
                                this._updateCount(d.data?.cart_count ?? 0);
                                if (d.data?.cart_html && this._drawer) {
                                    this._drawer.querySelector('[data-cart-items]').innerHTML = d.data.cart_html;
                                }
                                window.SwiftCart?.Toast.success(`${name} restored`);
                            }
                        });
                    },
                });
            } else {
                if (row) row.style.opacity = '';
                window.SwiftCart?.Toast.error(data.message ?? 'Could not remove item');
            }

        } catch {
            if (row) row.style.opacity = '';
            window.SwiftCart?.Toast.error('Connection error. Please try again.');
        } finally {
            btn.disabled = false;
        }
    },

    _toggleWishlist(btn) {
        const productId = btn.dataset.wishlist;
        const isActive  = btn.classList.contains('is-active');

        // Optimistic UI + bounce
        btn.classList.toggle('is-active');
        btn.classList.remove('is-bumped');
        void btn.offsetWidth;
        btn.classList.add('is-bumped');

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

                // Trigger badge pop animation
                el.classList.remove('is-bumped');
                // Force reflow so animation replays
                void el.offsetWidth;
                el.classList.add('is-bumped');
            });
    },

    _openDrawer(html) {
        if (!this._drawer) return;
        const items = this._drawer.querySelector('[data-cart-items]');
        if (items) items.innerHTML = html;
        this._drawer.classList.add('is-open');
        this._drawer.setAttribute('aria-hidden', 'false');
        document.getElementById('sc-cart-shade')?.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    },

    _closeDrawer() {
        if (!this._drawer) return;
        this._drawer.classList.remove('is-open');
        this._drawer.setAttribute('aria-hidden', 'true');
        document.getElementById('sc-cart-shade')?.classList.remove('is-open');
        document.body.style.overflow = '';
    },
};

export default Cart;
