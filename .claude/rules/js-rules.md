# SwiftCart JavaScript Rules

## Core Philosophy

**PHP renders. JS enhances.**

The page must work without JavaScript. PHP outputs complete, readable HTML.
JS then attaches behaviour using `data-*` attributes as the bridge.
Never build HTML from scratch in JS — only update what PHP already rendered.

---

## The Module Pattern — all JS follows this structure

```js
// themes/default/assets/js/modules/cart.js

const Cart = {

    // ── initialise once DOM is ready ──
    init() {
        // Event delegation — one listener, catches ALL matching elements
        // Works even on dynamically added product cards
        document.addEventListener('click', e => {
            const btn = e.target.closest('[data-add-to-cart]');
            if (btn) this.addItem(btn);

            const removeBtn = e.target.closest('[data-remove-from-cart]');
            if (removeBtn) this.removeItem(removeBtn);
        });

        // Close drawer on overlay click
        document.addEventListener('click', e => {
            if (e.target.matches('[data-close-drawer]')) this.closeDrawer();
        });
    },

    // ── Fetch POST to PHP API ──
    async addItem(btn) {
        const id   = btn.dataset.addToCart;     // data-add-to-cart="42"
        const name = btn.dataset.productName;   // data-product-name="Blue Shoes"

        btn.disabled    = true;
        btn.textContent = 'Adding…';

        try {
            const res  = await fetch('/api/cart/add', {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': SwiftCart.csrf(),
                },
                body: JSON.stringify({ product_id: id, qty: 1 }),
            });

            const data = await res.json();

            if (data.success) {
                this.updateCount(data.data.cart_count);
                this.openDrawer(data.data.cart_html);
                SwiftCart.Toast.show(`${name} added to cart`, 'success');
            } else {
                SwiftCart.Toast.show(data.message, 'error');
            }

        } catch {
            SwiftCart.Toast.show('Connection error. Please try again.', 'error');
        } finally {
            btn.disabled    = false;
            btn.textContent = 'Add to cart';
        }
    },

    updateCount(count) {
        document.querySelectorAll('[data-cart-count]')
            .forEach(el => el.textContent = count);
    },

    openDrawer(html) {
        const drawer = document.getElementById('sc-cart-drawer');
        drawer.querySelector('[data-cart-items]').innerHTML = html;
        drawer.classList.add('is-open');
        document.body.classList.add('drawer-open');
        drawer.setAttribute('aria-hidden', 'false');
    },

    closeDrawer() {
        const drawer = document.getElementById('sc-cart-drawer');
        drawer.classList.remove('is-open');
        document.body.classList.remove('drawer-open');
        drawer.setAttribute('aria-hidden', 'true');
    },
};

export default Cart;
```

---

## Data Attribute Bridge — how PHP talks to JS

```php
<!-- PHP renders this — JS reads the data-* attributes -->
<button
    class="sc-btn sc-btn--primary"
    data-add-to-cart="<?= e($product->id) ?>"
    data-product-name="<?= e($product->name) ?>"
    data-product-price="<?= e($product->price) ?>"
    data-stock="<?= e($product->stock) ?>"
>
    Add to cart
</button>
```

```js
// JS reads them via dataset
const id    = btn.dataset.addToCart;     // "42"
const name  = btn.dataset.productName;  // "Blue Shoes"  (camelCase auto-converts)
const price = btn.dataset.productPrice; // "29.99"
const stock = parseInt(btn.dataset.stock, 10); // 5
```

**Rules:**
- `data-product-id` → `btn.dataset.productId` (auto camelCased)
- All values are strings — parse numbers explicitly: `parseInt()`, `parseFloat()`
- Never put logic in data attributes — only data

---

## Fetch API Rules

```js
// ✅ Always include CSRF token on POST/PUT/DELETE
const res = await fetch('/api/cart/add', {
    method:  'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': SwiftCart.csrf(),  // reads <meta name="csrf-token">
    },
    body: JSON.stringify(payload),
});

// ✅ Always check res.ok before parsing
if (!res.ok) {
    throw new Error(`HTTP ${res.status}`);
}
const data = await res.json();

// ✅ Always handle errors with try/catch
try {
    const data = await fetchSomething();
} catch (err) {
    SwiftCart.Toast.show('Something went wrong', 'error');
    console.error(err);
}

// ❌ Never chain .then() — use async/await
fetch(url).then(r => r.json()).then(d => ...) // messy, harder to error-handle
```

---

## Event Delegation — always prefer this

```js
// ✅ One listener on document — handles ALL matching elements
// Works for elements added dynamically (e.g. AJAX-loaded products)
document.addEventListener('click', e => {
    const btn = e.target.closest('[data-add-to-cart]');
    if (btn) Cart.addItem(btn);
});

// ❌ Never attach to every element — breaks for dynamic content
document.querySelectorAll('[data-add-to-cart]').forEach(btn => {
    btn.addEventListener('click', () => Cart.addItem(btn)); // breaks on AJAX load
});
```

---

## Debouncing — for search and filter inputs

```js
// Write debounce from scratch — no library needed
function debounce(fn, delay = 300) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

// Usage — live search waits until user stops typing
const Search = {
    init() {
        const input = document.getElementById('sc-search-input');
        if (!input) return;

        input.addEventListener('input', debounce(e => {
            this.query(e.target.value.trim());
        }, 300));
    },

    async query(term) {
        if (term.length < 2) {
            this.hideResults();
            return;
        }
        const res  = await fetch(`/api/search?q=${encodeURIComponent(term)}`);
        const data = await res.json();
        this.renderResults(data.data.products);
    },

    renderResults(products) {
        const container = document.getElementById('sc-search-results');
        container.innerHTML = products.map(p => `
            <a href="/product/${p.slug}" class="sc-search__result">
                <img src="${p.image}" alt="" width="40" height="40">
                <span>${p.name}</span>
                <span class="sc-search__price">${p.price_formatted}</span>
            </a>
        `).join('');
        container.hidden = products.length === 0;
    },

    hideResults() {
        document.getElementById('sc-search-results').hidden = true;
    },
};
```

---

## URL / History API — for filters without reload

```js
// When category filter changes — update URL without reload
const Filter = {
    apply(params) {
        const url = new URL(window.location.href);

        // Set/update query params
        Object.entries(params).forEach(([key, value]) => {
            if (value) url.searchParams.set(key, value);
            else url.searchParams.delete(key);
        });

        // Push new URL — back button works, link is shareable
        history.pushState({}, '', url.toString());

        // Fetch updated products
        this.fetchProducts(url.searchParams);
    },

    init() {
        // Handle browser back/forward button
        window.addEventListener('popstate', () => {
            const params = new URLSearchParams(window.location.search);
            this.fetchProducts(params);
        });
    },
};
```

---

## theme.js Entry Point — how all modules boot

```js
// themes/default/assets/js/theme.js

import Cart     from './modules/cart.js';
import Toast    from './modules/toast.js';
import Search   from './modules/search.js';
import Gallery  from './modules/gallery.js';
import Variants from './modules/variants.js';
import Checkout from './modules/checkout.js';
import Filter   from './modules/filter.js';

const SwiftCart = {

    // Boot sequence — Toast first (others depend on it)
    init() {
        this.Toast    = Toast;
        this.Cart     = Cart;
        this.Search   = Search;
        this.Gallery  = Gallery;
        this.Variants = Variants;
        this.Checkout = Checkout;
        this.Filter   = Filter;

        Toast.init();
        Cart.init();
        Search.init();
        Gallery.init();
        Variants.init();
        Checkout.init();
        Filter.init();
    },

    // Read CSRF token from meta tag (PHP outputs this in layout.php)
    csrf() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    },
};

document.addEventListener('DOMContentLoaded', () => SwiftCart.init());

// Expose globally so themes can extend it
window.SwiftCart = SwiftCart;
```

---

## JS Modules Inventory

| Module       | File                   | Responsibility                                |
|---|---|---|
| `Cart`       | modules/cart.js        | Add/remove/update, drawer open/close, count   |
| `Toast`      | modules/toast.js       | Success/error/info notifications              |
| `Search`     | modules/search.js      | Debounced live search, dropdown results       |
| `Gallery`    | modules/gallery.js     | Thumbnail → main image, touch swipe           |
| `Variants`   | modules/variants.js    | Size/colour selection, price + stock update   |
| `Checkout`   | modules/checkout.js    | Step validation, coupon AJAX, live totals     |
| `Filter`     | modules/filter.js      | Category/price filter, URL params, no reload  |

---

## What NEVER to do in SwiftCart JS

```js
// ❌ No jQuery — ever
$('.btn').click(fn);
$.ajax({ url, ... });

// ❌ No inline onclick in PHP templates
<button onclick="addToCart(42)">  // use data-* attributes instead

// ❌ No document.write()
document.write('<script>...');

// ❌ No innerHTML with user data (XSS)
el.innerHTML = userInput;         // use textContent for text
el.textContent = userInput;       // ✅ safe

// ❌ No alert() or confirm() — use Toast or modal
alert('Added to cart');           // use Toast.show(...)

// ❌ No var — use const/let only
var count = 0;                    // use const or let

// ❌ No loose equality
if (id == '42') {}               // use ===
if (id === 42) {}                // ✅
```
