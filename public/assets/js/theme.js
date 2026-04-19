/**
 * SwiftCart — Default Theme JS
 * Entry point. Imports and boots all modules.
 * Loaded as <script type="module"> so ES2022 features are safe.
 */

import Toast        from './modules/toast.js';
import MobileNav    from './modules/mobile-nav.js';
import Search       from './modules/search.js';
import Cart         from './modules/cart.js';
import FAQ          from './modules/faq.js';
import ProductTabs  from './modules/product-tabs.js';
import Animations   from './modules/animations.js';
import ScrollTop    from './modules/scroll-top.js';
import Modal        from './modules/modal.js';
import AnnounceBar  from './modules/announce-bar.js';
import Gallery      from './modules/gallery.js';
import Quantity     from './modules/quantity.js';
import FormValidate from './modules/form-validate.js';
import PageLoader   from './modules/page-loader.js';
import Newsletter      from './modules/newsletter.js';
import ListingFilter   from './modules/listing-filter.js';
import PdpSelectors    from './modules/pdp-selectors.js';

const SwiftCart = {

    Toast,
    MobileNav,
    Search,
    Cart,
    FAQ,
    ProductTabs,
    Animations,
    ScrollTop,
    Modal,
    AnnounceBar,
    Gallery,
    Quantity,
    FormValidate,
    PageLoader,
    Newsletter,
    ListingFilter,
    PdpSelectors,

    init() {
        Toast.init();
        MobileNav.init();
        Search.init();
        Cart.init();
        FAQ.init();
        ProductTabs.init();
        Animations.init();
        ScrollTop.init();
        Modal.init();
        AnnounceBar.init();
        Gallery.init();
        Quantity.init();
        FormValidate.init();
        PageLoader.init();
        Newsletter.init();
        ListingFilter.init();
        PdpSelectors.init();
    },

    /** Read CSRF token written by PHP into <meta name="csrf-token"> */
    csrf() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    },
};

document.addEventListener('DOMContentLoaded', () => SwiftCart.init());

// Expose globally so inline scripts and plugins can reach it
window.SwiftCart = SwiftCart;
