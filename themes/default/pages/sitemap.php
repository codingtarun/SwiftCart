<div class="page-hero page-hero--light">
    <div class="container">
        <h1 class="page-hero__title">Sitemap</h1>
        <p class="page-hero__sub">A complete map of all pages on SwiftCart.</p>
    </div>
</div>

<div class="container" style="padding:48px var(--gutter); max-width:900px;">
    <div class="sitemap-grid">
        <div class="sitemap-section">
            <h3>Shop</h3>
            <ul>
                <li><a href="<?= url('products') ?>">All Products</a></li>
                <li><a href="<?= url('categories') ?>">All Categories</a></li>
                <li><a href="<?= url('products?sort=new') ?>">New Arrivals</a></li>
                <li><a href="<?= url('products?sort=sale') ?>">On Sale</a></li>
                <li><a href="<?= url('products?featured=1') ?>">Featured Products</a></li>
            </ul>
        </div>
        <div class="sitemap-section">
            <h3>Account</h3>
            <ul>
                <li><a href="<?= url('login') ?>">Sign In</a></li>
                <li><a href="<?= url('register') ?>">Create Account</a></li>
                <li><a href="<?= url('account') ?>">My Account</a></li>
                <li><a href="<?= url('account/orders') ?>">My Orders</a></li>
                <li><a href="<?= url('account/wishlist') ?>">Wishlist</a></li>
                <li><a href="<?= url('account/addresses') ?>">Addresses</a></li>
                <li><a href="<?= url('account/returns') ?>">Returns</a></li>
            </ul>
        </div>
        <div class="sitemap-section">
            <h3>Order</h3>
            <ul>
                <li><a href="<?= url('cart') ?>">Cart</a></li>
                <li><a href="<?= url('checkout') ?>">Checkout</a></li>
                <li><a href="<?= url('track') ?>">Track Order</a></li>
            </ul>
        </div>
        <div class="sitemap-section">
            <h3>Help</h3>
            <ul>
                <li><a href="<?= url('contact') ?>">Contact Us</a></li>
                <li><a href="<?= url('faq') ?>">FAQ</a></li>
                <li><a href="<?= url('shipping') ?>">Shipping Info</a></li>
                <li><a href="<?= url('returns') ?>">Returns Policy</a></li>
            </ul>
        </div>
        <div class="sitemap-section">
            <h3>Company</h3>
            <ul>
                <li><a href="<?= url('about') ?>">About Us</a></li>
                <li><a href="<?= url('privacy') ?>">Privacy Policy</a></li>
                <li><a href="<?= url('terms') ?>">Terms of Use</a></li>
            </ul>
        </div>
    </div>
</div>
