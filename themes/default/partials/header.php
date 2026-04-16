<header class="site-header">
    <div class="site-header__inner">

        <!-- Logo -->
        <a href="<?= url() ?>" class="site-header__logo">
            <img src="/assets/images/brand/swiftcart-wordmark.svg"
                 alt="<?= e(\Core\Config::get('store.name', 'SwiftCart')) ?>"
                 width="130" height="26">
        </a>

        <!-- Desktop nav -->
        <nav class="site-header__nav" aria-label="Main navigation">
            <a href="<?= url() ?>"             class="site-header__nav-link">Home</a>
            <a href="<?= url('products') ?>"   class="site-header__nav-link">Shop</a>
            <a href="<?= url('categories') ?>" class="site-header__nav-link">Categories</a>
            <a href="<?= url('about') ?>"      class="site-header__nav-link">About</a>
            <a href="<?= url('contact') ?>"    class="site-header__nav-link">Contact</a>
        </nav>

        <!-- Right actions -->
        <div class="site-header__actions">

            <!-- Search -->
            <button class="hdr-icon-btn" id="search-toggle" aria-label="Search">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="8.5" cy="8.5" r="6"/>
                    <path d="M13.5 13.5L18 18"/>
                </svg>
            </button>

            <!-- Wishlist -->
            <a href="<?= url('account/wishlist') ?>" class="hdr-icon-btn" aria-label="Wishlist">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M10 17s-7-4.5-7-9a4 4 0 0 1 7-2.65A4 4 0 0 1 17 8c0 4.5-7 9-7 9z"/>
                </svg>
            </a>

            <!-- Account -->
            <a href="<?= url('account') ?>" class="hdr-icon-btn" aria-label="Account">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="10" cy="7" r="3.5"/>
                    <path d="M2 18c0-4 3.5-7 8-7s8 3 8 7"/>
                </svg>
            </a>

            <!-- Cart -->
            <a href="<?= url('cart') ?>" class="hdr-cart-btn" aria-label="Cart">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M1 1h3l2 9h9l2-6H6"/>
                    <circle cx="8"  cy="17" r="1.2" fill="currentColor" stroke="none"/>
                    <circle cx="15" cy="17" r="1.2" fill="currentColor" stroke="none"/>
                </svg>
                <span class="hdr-cart-badge" data-cart-count>0</span>
            </a>

            <!-- Mobile hamburger -->
            <button class="site-header__mobile-toggle" id="mobile-nav-open" aria-label="Open menu">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M2 5h16M2 10h16M2 15h16"/>
                </svg>
            </button>

        </div>
    </div>

    <!-- Search bar — slides down when open -->
    <div class="site-search" id="site-search" aria-hidden="true">
        <div class="site-search__inner">
            <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="8.5" cy="8.5" r="6"/><path d="M13.5 13.5L18 18"/>
            </svg>
            <input type="search" class="site-search__input" placeholder="Search products…"
                   id="search-input" autocomplete="off">
            <button class="site-search__close" id="search-close" aria-label="Close search">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 4l12 12M16 4L4 16"/>
                </svg>
            </button>
        </div>
        <div class="site-search__results" id="search-results" hidden></div>
    </div>
</header>

<!-- Mobile nav drawer -->
<div class="mobile-nav" id="mobile-nav">
    <div class="mobile-nav__backdrop" id="mobile-nav-backdrop"></div>
    <div class="mobile-nav__panel">

        <button class="mobile-nav__close" id="mobile-nav-close" aria-label="Close menu">
            <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M4 4l12 12M16 4L4 16"/>
            </svg>
        </button>

        <img src="/assets/images/brand/swiftcart-wordmark.svg"
             alt="SwiftCart" width="110" height="22" style="margin-bottom: 24px;">

        <a href="<?= url() ?>"             class="mobile-nav__link">Home</a>
        <a href="<?= url('products') ?>"   class="mobile-nav__link">Shop</a>
        <a href="<?= url('categories') ?>" class="mobile-nav__link">Categories</a>
        <a href="<?= url('about') ?>"      class="mobile-nav__link">About</a>
        <a href="<?= url('contact') ?>"    class="mobile-nav__link">Contact</a>

        <div style="height: 1px; background: var(--border); margin: 16px 0;"></div>

        <a href="<?= url('account') ?>"          class="mobile-nav__link">My Account</a>
        <a href="<?= url('account/orders') ?>"   class="mobile-nav__link">My Orders</a>
        <a href="<?= url('account/wishlist') ?>" class="mobile-nav__link">Wishlist</a>
        <a href="<?= url('cart') ?>"             class="mobile-nav__link">Cart</a>

    </div>
</div>
