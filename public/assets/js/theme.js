/**
 * SwiftCart — Default Theme JS
 * Entry point. Imports and boots all modules.
 * Loaded as <script type="module"> so ES2022 features are safe.
 */

import Toast       from './modules/toast.js';
import MobileNav   from './modules/mobile-nav.js';
import Search      from './modules/search.js';
import Cart        from './modules/cart.js';
import FAQ         from './modules/faq.js';
import ProductTabs from './modules/product-tabs.js';

const SwiftCart = {

    Toast,
    MobileNav,
    Search,
    Cart,
    FAQ,
    ProductTabs,

    init() {
        Toast.init();
        MobileNav.init();
        Search.init();
        Cart.init();
        FAQ.init();
        ProductTabs.init();
    },

    /** Read CSRF token written by PHP into <meta name="csrf-token"> */
    csrf() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    },
};

document.addEventListener('DOMContentLoaded', () => SwiftCart.init());

// Expose globally so inline scripts and plugins can reach it
window.SwiftCart = SwiftCart;
