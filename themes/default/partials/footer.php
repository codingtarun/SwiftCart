<footer class="site-footer">
    <div class="container">

        <!-- Top row — brand + links -->
        <div class="site-footer__grid">

            <!-- Brand column -->
            <div class="site-footer__brand-col">
                <img src="/assets/images/brand/swiftcart-wordmark.svg"
                     alt="<?= e(\Core\Config::get('store.name', 'SwiftCart')) ?>"
                     width="120" height="24" class="site-footer__logo">
                <p class="site-footer__tagline">
                    Fast stores for small business. Quality products, delivered fast.
                </p>
                <div class="site-footer__socials">
                    <a href="#" class="social-btn" aria-label="Instagram">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="2" y="2" width="20" height="20" rx="5"/>
                            <circle cx="12" cy="12" r="5"/>
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                        </svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="Facebook">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="Twitter / X">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 4l16 16M4 20L20 4"/>
                        </svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="YouTube">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="2" y="5" width="20" height="14" rx="4"/>
                            <path d="M10 9l5 3-5 3V9z" fill="currentColor" stroke="none"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Shop links -->
            <div>
                <div class="site-footer__col-title">Shop</div>
                <ul class="site-footer__links">
                    <li><a href="<?= url('products') ?>">All Products</a></li>
                    <li><a href="<?= url('categories') ?>">Categories</a></li>
                    <li><a href="<?= url('products?sort=new') ?>">New Arrivals</a></li>
                    <li><a href="<?= url('products?sort=sale') ?>">On Sale</a></li>
                    <li><a href="<?= url('products?featured=1') ?>">Featured</a></li>
                </ul>
            </div>

            <!-- Account links -->
            <div>
                <div class="site-footer__col-title">Account</div>
                <ul class="site-footer__links">
                    <li><a href="<?= url('account') ?>">My Account</a></li>
                    <li><a href="<?= url('account/orders') ?>">My Orders</a></li>
                    <li><a href="<?= url('account/wishlist') ?>">Wishlist</a></li>
                    <li><a href="<?= url('account/addresses') ?>">Addresses</a></li>
                    <li><a href="<?= url('account/returns') ?>">Returns</a></li>
                </ul>
            </div>

            <!-- Help links -->
            <div>
                <div class="site-footer__col-title">Help</div>
                <ul class="site-footer__links">
                    <li><a href="<?= url('contact') ?>">Contact Us</a></li>
                    <li><a href="<?= url('faq') ?>">FAQ</a></li>
                    <li><a href="<?= url('shipping') ?>">Shipping Info</a></li>
                    <li><a href="<?= url('returns') ?>">Returns Policy</a></li>
                    <li><a href="<?= url('track') ?>">Track Order</a></li>
                </ul>
            </div>

        </div>

        <!-- Newsletter strip -->
        <div class="site-footer__newsletter">
            <div class="site-footer__newsletter-text">
                <strong>Stay in the loop</strong>
                <span>Get deals, new arrivals, and updates — no spam.</span>
            </div>
            <form class="site-footer__newsletter-form" action="<?= url('newsletter/subscribe') ?>" method="POST">
                <input type="hidden" name="_csrf" value="">
                <input type="email" name="email" placeholder="Your email address" required class="newsletter-input">
                <button type="submit" class="btn btn--primary btn--sm">Subscribe</button>
            </form>
        </div>

        <!-- Bottom bar -->
        <div class="site-footer__bottom">
            <span>&copy; <?= date('Y') ?> <?= e(\Core\Config::get('store.name', 'SwiftCart')) ?>. All rights reserved.</span>
            <div class="site-footer__bottom-links">
                <a href="<?= url('privacy') ?>">Privacy Policy</a>
                <a href="<?= url('terms') ?>">Terms of Use</a>
                <a href="<?= url('sitemap') ?>">Sitemap</a>
            </div>
            <span class="site-footer__powered">
                Powered by <a href="#" style="color:inherit; font-weight:600;">SwiftCart</a>
            </span>
        </div>

    </div>
</footer>

<!-- Cart drawer — present on every page, opened by JS -->
<div class="cart-drawer" id="sc-cart-drawer" aria-hidden="true" aria-label="Your cart">
    <div class="cart-drawer__backdrop" data-close-drawer></div>
    <div class="cart-drawer__panel">

        <div class="cart-drawer__header">
            <span class="cart-drawer__title">Your Cart</span>
            <button class="cart-drawer__close" data-close-drawer aria-label="Close cart">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 4l12 12M16 4L4 16"/>
                </svg>
            </button>
        </div>

        <div class="cart-drawer__items" data-cart-items>
            <!-- PHP/JS will inject cart item rows here -->
            <div class="cart-drawer__empty">
                <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
                <p>Your cart is empty</p>
                <a href="<?= url('products') ?>">Start shopping</a>
            </div>
        </div>

        <div class="cart-drawer__footer">
            <div class="cart-drawer__subtotal">
                <span class="cart-drawer__subtotal-label">Subtotal</span>
                <span class="cart-drawer__subtotal-amount" data-cart-subtotal>₹0</span>
            </div>
            <a href="<?= url('checkout') ?>" class="btn btn--primary btn--full">Checkout</a>
            <a href="<?= url('cart') ?>" class="btn btn--secondary btn--full">View cart</a>
        </div>

    </div>
</div>
