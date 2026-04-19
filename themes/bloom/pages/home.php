<?php
$categories = [
    ['name' => 'Skincare',    'slug' => 'skincare',    'count' => 78, 'color' => '#FFF1F2', 'icon' => '<circle cx="8" cy="5" r="4"/><path d="M4 9c0 4 2 7 4 7s4-3 4-7"/>'],
    ['name' => 'Makeup',      'slug' => 'makeup',      'count' => 92, 'color' => '#FDF2F8', 'icon' => '<path d="M3 14l3-8h4l3 8"/><circle cx="8" cy="5" r="1.5"/>'],
    ['name' => 'Haircare',    'slug' => 'haircare',    'count' => 56, 'color' => '#FAF5FF', 'icon' => '<path d="M8 2c3 0 5 2 5 5s-2 5-5 5-5-2-5-5 2-5 5-5z"/><path d="M5 12v3M11 12v3M8 13v3"/>'],
    ['name' => 'Fragrances',  'slug' => 'fragrances',  'count' => 34, 'color' => '#FFF7ED', 'icon' => '<rect x="4" y="6" width="8" height="8" rx="1"/><path d="M6 6V4a2 2 0 014 0v2"/><path d="M8 2v2"/>'],
    ['name' => 'Bath & Body', 'slug' => 'bath-body',   'count' => 67, 'color' => '#ECFDF5', 'icon' => '<circle cx="8" cy="8" r="6"/><path d="M8 4c-1 2-1 4 0 6"/><path d="M5 6c2 1 4 1 6 0"/>'],
    ['name' => 'Wellness',    'slug' => 'wellness',    'count' => 45, 'color' => '#EFF6FF', 'icon' => '<path d="M8 1l1.5 3 3.5.5-2.5 2.4.6 3.4L8 9l-3.1 1.3.6-3.4L3 4.5 6.5 4z"/>'],
];

$products = [
    ['id'=>1, 'name'=>'Vitamin C Brightening Serum 30ml',  'slug'=>'vitamin-c-serum',     'price'=>1299, 'original_price'=>1799, 'rating'=>4.8, 'reviews'=>423, 'badge'=>'Best Seller','image'=>null],
    ['id'=>2, 'name'=>'Rose Petal Hydrating Mist',         'slug'=>'rose-hydrating-mist',  'price'=>699,  'original_price'=>null, 'rating'=>4.7, 'reviews'=>289, 'badge'=>'New',       'image'=>null],
    ['id'=>3, 'name'=>'Matte Velvet Lipstick — Berry',     'slug'=>'matte-lipstick-berry', 'price'=>499,  'original_price'=>699,  'rating'=>4.6, 'reviews'=>567, 'badge'=>'Sale',      'image'=>null],
    ['id'=>4, 'name'=>'Argan Oil Hair Repair Mask',        'slug'=>'argan-hair-mask',      'price'=>899,  'original_price'=>null, 'rating'=>4.9, 'reviews'=>178, 'badge'=>null,        'image'=>null],
    ['id'=>5, 'name'=>'SPF 50+ Invisible Sunscreen',       'slug'=>'spf50-sunscreen',      'price'=>599,  'original_price'=>null, 'rating'=>4.8, 'reviews'=>912, 'badge'=>'Popular',   'image'=>null],
    ['id'=>6, 'name'=>'Lavender Sleep Essential Oil',       'slug'=>'lavender-sleep-oil',   'price'=>449,  'original_price'=>599,  'rating'=>4.7, 'reviews'=>345, 'badge'=>'Sale',      'image'=>null],
    ['id'=>7, 'name'=>'Silk Protein Shampoo 300ml',        'slug'=>'silk-protein-shampoo',  'price'=>549,  'original_price'=>null, 'rating'=>4.5, 'reviews'=>234, 'badge'=>null,        'image'=>null],
    ['id'=>8, 'name'=>'24K Gold Sheet Mask (5 Pack)',      'slug'=>'gold-sheet-mask',       'price'=>799,  'original_price'=>999,  'rating'=>4.9, 'reviews'=>678, 'badge'=>'Sale',      'image'=>null],
];
?>

<!-- ── HERO ──────────────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero__inner container">
        <div class="hero__text" data-animate>
            <p class="hero__eyebrow">Glow from within</p>
            <h1 class="hero__heading">
                Beauty that<br>
                <span class="hero__heading-accent">feels like you.</span>
            </h1>
            <p class="hero__sub">
                Clean beauty essentials, skincare routines, and self-care rituals.
                Cruelty-free, always.
            </p>
            <div class="hero__actions">
                <a href="<?= url('products') ?>" class="btn btn--primary btn--lg">Shop bestsellers</a>
                <a href="<?= url('categories') ?>" class="btn btn--secondary btn--lg">Explore routines</a>
            </div>
            <div class="hero__trust">
                <span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8l4 4 8-8"/></svg>
                    100% cruelty-free
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8l4 4 8-8"/></svg>
                    Free samples with every order
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8l4 4 8-8"/></svg>
                    Dermatologist tested
                </span>
            </div>
        </div>
        <div class="hero__visual">
            <div class="hero__placeholder">
                <div class="hero__placeholder-inner">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <circle cx="12" cy="8" r="5"/><path d="M7 13c0 5 2 9 5 9s5-4 5-9"/>
                    </svg>
                    <p style="margin-top:12px; font-size:15px; font-weight:600; letter-spacing:1px; opacity:0.8;">BLOOM</p>
                    <p style="font-size:12px; opacity:0.4; margin-top:4px;">Your banner image here</p>
                </div>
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
                Use code <strong>BLOOM15</strong> for 15% off skincare
            </span>
            <span>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 8h10M8 4l4 4-4 4"/><circle cx="14" cy="8" r="1" fill="currentColor" stroke="none"/></svg>
                Free deluxe samples on orders above ₹599
            </span>
            <span>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 12V4l6-2 6 2v8l-6 2-6-2z"/></svg>
                100% vegan and cruelty-free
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
                <p class="section-sub">Find your perfect routine</p>
            </div>
            <a href="<?= url('categories') ?>" class="section-link">View all <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h10M9 4l4 4-4 4"/></svg></a>
        </div>
        <div class="category-grid" data-animate-stagger>
            <?php foreach ($categories as $cat): ?>
            <a href="<?= url('category/' . $cat['slug']) ?>" class="category-card" style="--cat-color: <?= e($cat['color']) ?>">
                <div class="category-card__icon"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><?= $cat['icon'] ?></svg></div>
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
                <h2 class="section-title">Bestsellers</h2>
                <p class="section-sub">Loved by thousands</p>
            </div>
            <a href="<?= url('products') ?>" class="section-link">View all <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h10M9 4l4 4-4 4"/></svg></a>
        </div>
        <div class="product-grid" data-animate-stagger>
            <?php foreach ($products as $p): ?>
            <?php require THEMES . '/default/components/product-card.php'; ?>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- ── PROMO BANNER ───────────────────────────────────────────────── -->
<section class="promo-banner" data-animate>
    <div class="container">
        <div class="promo-banner__inner">
            <div class="promo-banner__text">
                <h2 class="promo-banner__heading">Join the Bloom Club</h2>
                <p class="promo-banner__sub">Get exclusive discounts, early access to new launches, and a free birthday gift every year.</p>
                <a href="<?= url('register') ?>" class="btn btn--amber btn--lg">Join free</a>
            </div>
            <div class="promo-banner__stats">
                <div class="promo-stat"><span class="promo-stat__value">8,000+</span><span class="promo-stat__label">Products</span></div>
                <div class="promo-stat"><span class="promo-stat__value">45,000+</span><span class="promo-stat__label">Glow-getters</span></div>
                <div class="promo-stat"><span class="promo-stat__value">4.8★</span><span class="promo-stat__label">Average rating</span></div>
            </div>
        </div>
    </div>
</section>

<!-- ── WHY US ─────────────────────────────────────────────────────── -->
<section class="section">
    <div class="container">
        <div class="why-grid" data-animate-stagger>
            <div class="why-item"><div class="why-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><div class="why-item__title">Clean Beauty</div><div class="why-item__desc">No parabens, no sulfates, no harmful chemicals. Just pure, effective ingredients.</div></div>
            <div class="why-item"><div class="why-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div><div class="why-item__title">Fast Delivery</div><div class="why-item__desc">Free shipping over ₹599. Express delivery available in metros.</div></div>
            <div class="why-item"><div class="why-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12l9-9 9 9M5 10v9h14v-9"/><path d="M9 21v-6h6v6"/></svg></div><div class="why-item__title">Free Samples</div><div class="why-item__desc">Every order comes with 2 deluxe samples. Try before you commit.</div></div>
            <div class="why-item"><div class="why-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg></div><div class="why-item__title">Expert Support</div><div class="why-item__desc">Our skincare experts are available for personalized routine recommendations.</div></div>
        </div>
    </div>
</section>
