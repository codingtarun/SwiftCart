<?php
// Placeholder data — replaced with real DB queries in Session 8
$categories = [
    ['name' => 'Electronics',   'slug' => 'electronics',   'count' => 48, 'color' => '#EFF6FF', 'icon' => '<path d="M4 3h8v10H4z"/><path d="M8 13v3M5 16h6"/><rect x="2" y="5" width="12" height="8" rx="1"/>'],
    ['name' => 'Fashion',       'slug' => 'fashion',       'count' => 92, 'color' => '#FDF2F8', 'icon' => '<path d="M6 2l2 4h4l2-4"/><path d="M4 6l-2 12h16L16 6"/><path d="M8 6v8M12 6v8"/>'],
    ['name' => 'Home & Living', 'slug' => 'home-living',   'count' => 35, 'color' => '#F0FDF4', 'icon' => '<path d="M2 10L8 4l6 6"/><path d="M4 10v6h8v-6"/><path d="M7 16v-4h2v4"/>'],
    ['name' => 'Sports',        'slug' => 'sports',        'count' => 29, 'color' => '#FFFBEB', 'icon' => '<circle cx="8" cy="8" r="6"/><path d="M8 2c2 3 2 8 0 12"/><path d="M2 8c3-2 8-2 12 0"/>'],
    ['name' => 'Books',         'slug' => 'books',         'count' => 114,'color' => '#FFF7ED', 'icon' => '<rect x="3" y="2" width="10" height="13" rx="1"/><path d="M3 6h10M3 10h7"/>'],
    ['name' => 'Beauty',        'slug' => 'beauty',        'count' => 57, 'color' => '#FDF4FF', 'icon' => '<path d="M8 2v6l2 2"/><circle cx="8" cy="11" r="4"/>'],
];

$products = [
    ['id'=>1, 'name'=>'Wireless Noise-Cancelling Headphones', 'slug'=>'wireless-headphones',  'price'=>4999,  'original_price'=>6999, 'rating'=>4.5, 'reviews'=>128, 'badge'=>'Sale',    'image'=>null],
    ['id'=>2, 'name'=>'Premium Cotton Kurta Set',              'slug'=>'cotton-kurta-set',      'price'=>1299,  'original_price'=>null, 'rating'=>4.8, 'reviews'=>64,  'badge'=>'New',     'image'=>null],
    ['id'=>3, 'name'=>'Stainless Steel Water Bottle 1L',       'slug'=>'steel-water-bottle',    'price'=>599,   'original_price'=>799,  'rating'=>4.6, 'reviews'=>243, 'badge'=>'Sale',    'image'=>null],
    ['id'=>4, 'name'=>'Yoga Mat Anti-Slip 6mm',                'slug'=>'yoga-mat-6mm',          'price'=>999,   'original_price'=>null, 'rating'=>4.3, 'reviews'=>89,  'badge'=>null,      'image'=>null],
    ['id'=>5, 'name'=>'Minimalist Leather Wallet',             'slug'=>'leather-wallet',        'price'=>849,   'original_price'=>1200, 'rating'=>4.7, 'reviews'=>176, 'badge'=>'Sale',    'image'=>null],
    ['id'=>6, 'name'=>'Smart LED Desk Lamp',                   'slug'=>'smart-desk-lamp',       'price'=>2499,  'original_price'=>null, 'rating'=>4.4, 'reviews'=>52,  'badge'=>'New',     'image'=>null],
    ['id'=>7, 'name'=>'Organic Green Tea 100g',                'slug'=>'organic-green-tea',     'price'=>349,   'original_price'=>null, 'rating'=>4.9, 'reviews'=>318, 'badge'=>'Popular', 'image'=>null],
    ['id'=>8, 'name'=>'Portable Bluetooth Speaker',            'slug'=>'bluetooth-speaker',     'price'=>1999,  'original_price'=>2799, 'rating'=>4.5, 'reviews'=>97,  'badge'=>'Sale',    'image'=>null],
];
?>

<!-- ── HERO ──────────────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero__inner container">
        <div class="hero__text">
            <p class="hero__eyebrow">New arrivals this week</p>
            <h1 class="hero__heading">
                Shop smarter.<br>
                <span class="hero__heading-accent">Live better.</span>
            </h1>
            <p class="hero__sub">
                Thousands of products, unbeatable prices, and same-day dispatch
                on orders before 2 PM.
            </p>
            <div class="hero__actions">
                <a href="<?= url('products') ?>" class="btn btn--primary btn--lg">Shop now</a>
                <a href="<?= url('categories') ?>" class="btn btn--secondary btn--lg">Browse categories</a>
            </div>
            <div class="hero__trust">
                <span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8l4 4 8-8"/></svg>
                    Free shipping over ₹999
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8l4 4 8-8"/></svg>
                    Easy 7-day returns
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8l4 4 8-8"/></svg>
                    Secure checkout
                </span>
            </div>
        </div>
        <div class="hero__visual">
            <!-- Placeholder visual — replaced with real image/banner -->
            <div class="hero__placeholder">
                <svg viewBox="0 0 400 320" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="400" height="320" rx="16" fill="#F3F4F6"/>
                    <rect x="40" y="40" width="160" height="160" rx="12" fill="#E5E7EB"/>
                    <rect x="220" y="40" width="140" height="72" rx="8" fill="#E5E7EB"/>
                    <rect x="220" y="124" width="140" height="76" rx="8" fill="#E5E7EB"/>
                    <rect x="40" y="216" width="100" height="64" rx="8" fill="#E5E7EB"/>
                    <rect x="152" y="216" width="100" height="64" rx="8" fill="#E5E7EB"/>
                    <rect x="264" y="216" width="96" height="64" rx="8" fill="#E5E7EB"/>
                    <circle cx="120" cy="120" r="32" fill="#D1D5DB"/>
                    <rect x="80" y="160" width="80" height="8" rx="4" fill="#D1D5DB"/>
                    <rect x="88" y="175" width="64" height="8" rx="4" fill="#E5E7EB"/>
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- ── ANNOUNCEMENT BAR ──────────────────────────────────────────── -->
<div class="announce-bar">
    <div class="container">
        <div class="announce-bar__inner">
            <span>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 1v7l4 2"/><circle cx="8" cy="8" r="7"/></svg>
                Limited time: Use code <strong>SWIFT20</strong> for 20% off your first order
            </span>
            <span>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 8h10M8 4l4 4-4 4"/><circle cx="14" cy="8" r="1" fill="currentColor" stroke="none"/></svg>
                Free shipping on orders above ₹999
            </span>
            <span>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 12V4l6-2 6 2v8l-6 2-6-2z"/></svg>
                Same-day dispatch before 2 PM
            </span>
        </div>
    </div>
</div>

<!-- ── CATEGORIES ────────────────────────────────────────────────── -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2 class="section-title">Shop by Category</h2>
                <p class="section-sub">Find exactly what you're looking for</p>
            </div>
            <a href="<?= url('categories') ?>" class="section-link">
                View all
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
            </a>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
            <a href="<?= url('category/' . $cat['slug']) ?>" class="category-card"
               style="--cat-color: <?= e($cat['color']) ?>">
                <div class="category-card__icon">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                        <?= $cat['icon'] ?>
                    </svg>
                </div>
                <div class="category-card__name"><?= e($cat['name']) ?></div>
                <div class="category-card__count"><?= $cat['count'] ?> products</div>
            </a>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- ── FEATURED PRODUCTS ──────────────────────────────────────────── -->
<section class="section section--gray">
    <div class="container">
        <div class="section-header">
            <div>
                <h2 class="section-title">Featured Products</h2>
                <p class="section-sub">Handpicked just for you</p>
            </div>
            <a href="<?= url('products') ?>" class="section-link">
                View all
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
            </a>
        </div>

        <div class="product-grid">
            <?php foreach ($products as $p): ?>
            <?php require __DIR__ . '/../components/product-card.php'; ?>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- ── PROMO BANNER ───────────────────────────────────────────────── -->
<section class="promo-banner">
    <div class="container">
        <div class="promo-banner__inner">
            <div class="promo-banner__text">
                <h2 class="promo-banner__heading">Get 20% off your first order</h2>
                <p class="promo-banner__sub">Sign up for a free account and unlock exclusive deals, early access, and member-only pricing.</p>
                <a href="<?= url('register') ?>" class="btn btn--amber btn--lg">Create free account</a>
            </div>
            <div class="promo-banner__stats">
                <div class="promo-stat">
                    <span class="promo-stat__value">10,000+</span>
                    <span class="promo-stat__label">Products</span>
                </div>
                <div class="promo-stat">
                    <span class="promo-stat__value">50,000+</span>
                    <span class="promo-stat__label">Happy customers</span>
                </div>
                <div class="promo-stat">
                    <span class="promo-stat__value">4.8★</span>
                    <span class="promo-stat__label">Average rating</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── WHY US ─────────────────────────────────────────────────────── -->
<section class="section">
    <div class="container">
        <div class="why-grid">
            <div class="why-item">
                <div class="why-item__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="why-item__title">Fast Delivery</div>
                <div class="why-item__desc">Same-day dispatch on orders placed before 2 PM. Pan-India delivery in 2–5 days.</div>
            </div>
            <div class="why-item">
                <div class="why-item__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="why-item__title">Secure Payment</div>
                <div class="why-item__desc">UPI, cards, net banking, and wallets — all transactions are 100% encrypted.</div>
            </div>
            <div class="why-item">
                <div class="why-item__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M3 12l9-9 9 9M5 10v9h14v-9"/>
                        <path d="M9 21v-6h6v6"/>
                    </svg>
                </div>
                <div class="why-item__title">Easy Returns</div>
                <div class="why-item__desc">Not satisfied? Return within 7 days — no questions asked, full refund guaranteed.</div>
            </div>
            <div class="why-item">
                <div class="why-item__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4l3 3"/>
                    </svg>
                </div>
                <div class="why-item__title">24/7 Support</div>
                <div class="why-item__desc">Our team is always on — chat, email, or call us anytime you need help.</div>
            </div>
        </div>
    </div>
</section>
