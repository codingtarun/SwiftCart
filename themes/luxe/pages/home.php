<?php
$collections = [
    ['name' => 'Spring Edit',    'slug' => 'spring-edit',    'desc' => 'Light fabrics, soft tones', 'count' => 42],
    ['name' => 'Evening Wear',   'slug' => 'evening-wear',   'desc' => 'After-dark elegance',       'count' => 28],
    ['name' => 'The Essentials', 'slug' => 'essentials',     'desc' => 'Wardrobe foundations',       'count' => 65],
];

$products = [
    ['id'=>1, 'name'=>'Silk Midi Wrap Dress',           'slug'=>'silk-midi-dress',    'price'=>6999, 'original_price'=>8999, 'rating'=>4.8, 'reviews'=>92,  'badge'=>'New',  'image'=>null],
    ['id'=>2, 'name'=>'Italian Leather Tote Bag',       'slug'=>'leather-tote',       'price'=>4999, 'original_price'=>null, 'rating'=>4.9, 'reviews'=>156, 'badge'=>null,   'image'=>null],
    ['id'=>3, 'name'=>'Gold Chain Necklace Set',        'slug'=>'gold-chain-set',     'price'=>2499, 'original_price'=>3499, 'rating'=>4.7, 'reviews'=>78,  'badge'=>'Sale', 'image'=>null],
    ['id'=>4, 'name'=>'Cashmere Blend Oversized Coat',  'slug'=>'cashmere-coat',      'price'=>12999,'original_price'=>null, 'rating'=>4.6, 'reviews'=>43,  'badge'=>'New',  'image'=>null],
    ['id'=>5, 'name'=>'Strappy Block Heel Sandals',     'slug'=>'block-heel-sandals', 'price'=>3299, 'original_price'=>4199, 'rating'=>4.5, 'reviews'=>67,  'badge'=>'Sale', 'image'=>null],
    ['id'=>6, 'name'=>'Classic Aviator Sunglasses',     'slug'=>'aviator-sunglasses', 'price'=>1899, 'original_price'=>null, 'rating'=>4.4, 'reviews'=>210, 'badge'=>null,   'image'=>null],
];
?>

<!-- ── 1. FULL-BLEED EDITORIAL HERO — no image box, just massive typography ─── -->
<section class="luxe-hero">
    <div class="luxe-hero__inner" data-animate>
        <p class="luxe-hero__label">The Spring 2026 Collection</p>
        <h1 class="luxe-hero__heading">Define<br>your<br><em>elegance.</em></h1>
        <p class="luxe-hero__sub">Curated fashion for those who know what they want.</p>
        <div class="luxe-hero__actions">
            <a href="<?= url('products') ?>" class="btn btn--primary btn--lg">Shop the collection</a>
        </div>
    </div>
    <div class="luxe-hero__scroll-hint">
        <span>Scroll</span>
        <svg width="12" height="24" viewBox="0 0 12 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2v16M2 14l4 4 4-4"/></svg>
    </div>
</section>

<!-- ── 2. ANNOUNCEMENT — thin gold bar ───────────────────────────────────── -->
<div class="announce-bar">
    <div class="container">
        <div class="announce-bar__inner">
            <span>Use code <strong>LUXE20</strong> for 20% off your first order</span>
            <span>Complimentary gift wrapping on all orders</span>
            <span>Free shipping above ₹999</span>
        </div>
    </div>
</div>

<!-- ── 3. SPLIT COLLECTIONS — two-column editorial blocks ────────────────── -->
<section class="luxe-collections">
    <?php foreach ($collections as $i => $col): ?>
    <a href="<?= url('category/' . $col['slug']) ?>" class="luxe-split <?= $i % 2 === 1 ? 'luxe-split--reverse' : '' ?>" data-animate>
        <div class="luxe-split__visual">
            <div class="luxe-split__placeholder">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" opacity="0.4">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8" cy="9" r="2"/><path d="M3 16l5-5 4 4 3-3 6 6"/>
                </svg>
            </div>
        </div>
        <div class="luxe-split__text">
            <span class="luxe-split__count"><?= $col['count'] ?> pieces</span>
            <h2 class="luxe-split__name"><?= e($col['name']) ?></h2>
            <p class="luxe-split__desc"><?= e($col['desc']) ?></p>
            <span class="luxe-split__cta">Explore collection →</span>
        </div>
    </a>
    <?php endforeach ?>
</section>

<!-- ── 4. HORIZONTAL LOOKBOOK STRIP — scrollable product strip ───────────── -->
<section class="luxe-lookbook">
    <div class="luxe-lookbook__header container">
        <h2 class="luxe-lookbook__title">Editor's Picks</h2>
        <a href="<?= url('products') ?>" class="luxe-lookbook__link">View all →</a>
    </div>
    <div class="luxe-lookbook__strip">
        <?php foreach ($products as $p): ?>
        <a href="<?= url('product/' . $p['slug']) ?>" class="luxe-lookbook__item">
            <div class="luxe-lookbook__img">
                <svg viewBox="0 0 240 320" fill="none"><rect width="240" height="320" fill="#F5F5F0"/><circle cx="120" cy="140" r="40" fill="#E8E8E3"/><rect x="80" y="200" width="80" height="8" rx="4" fill="#D4D4CF"/></svg>
            </div>
            <div class="luxe-lookbook__info">
                <span class="luxe-lookbook__name"><?= e($p['name']) ?></span>
                <span class="luxe-lookbook__price"><?= money($p['price']) ?></span>
            </div>
        </a>
        <?php endforeach ?>
    </div>
</section>

<!-- ── 5. BRAND VALUES — single row, editorial ──────────────────────────── -->
<section class="luxe-values">
    <div class="container">
        <div class="luxe-values__grid" data-animate-stagger>
            <div class="luxe-values__item">
                <span class="luxe-values__num">01</span>
                <h3>Authenticity</h3>
                <p>Every piece verified genuine. Direct from brands.</p>
            </div>
            <div class="luxe-values__item">
                <span class="luxe-values__num">02</span>
                <h3>Express Delivery</h3>
                <p>Next-day delivery. Free above ₹999.</p>
            </div>
            <div class="luxe-values__item">
                <span class="luxe-values__num">03</span>
                <h3>Luxury Packaging</h3>
                <p>Premium gift-ready packaging on every order.</p>
            </div>
            <div class="luxe-values__item">
                <span class="luxe-values__num">04</span>
                <h3>15-Day Returns</h3>
                <p>Hassle-free returns. Full refund guaranteed.</p>
            </div>
        </div>
    </div>
</section>

<!-- ── 6. JOIN CTA — full-width dark banner ─────────────────────────────── -->
<section class="luxe-cta">
    <div class="container" data-animate>
        <p class="luxe-cta__label">The Luxe Circle</p>
        <h2 class="luxe-cta__heading">Become a member.</h2>
        <p class="luxe-cta__sub">Early access, exclusive deals, and a 20% welcome discount.</p>
        <a href="<?= url('register') ?>" class="btn btn--primary btn--lg">Join free</a>
    </div>
</section>
