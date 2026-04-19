<?php
$products = [
    ['id'=>1, 'name'=>'Pro Max Wireless Earbuds ANC',     'slug'=>'pro-earbuds-anc',    'price'=>3999,  'original_price'=>5999, 'rating'=>4.7, 'reviews'=>342, 'badge'=>'Sale',    'image'=>null],
    ['id'=>2, 'name'=>'UltraSlim 15" Laptop i7/16GB',     'slug'=>'ultraslim-laptop',   'price'=>64999, 'original_price'=>null, 'rating'=>4.8, 'reviews'=>189, 'badge'=>'New',     'image'=>null],
    ['id'=>3, 'name'=>'RGB Mechanical Keyboard 75%',       'slug'=>'rgb-keyboard-75',    'price'=>4499,  'original_price'=>5499, 'rating'=>4.6, 'reviews'=>567, 'badge'=>'Sale',    'image'=>null],
    ['id'=>4, 'name'=>'4K Action Camera Waterproof',       'slug'=>'4k-action-cam',      'price'=>8999,  'original_price'=>null, 'rating'=>4.5, 'reviews'=>123, 'badge'=>null,      'image'=>null],
    ['id'=>5, 'name'=>'Smart Fitness Band Pro',            'slug'=>'fitness-band-pro',   'price'=>2999,  'original_price'=>3999, 'rating'=>4.4, 'reviews'=>891, 'badge'=>'Popular', 'image'=>null],
    ['id'=>6, 'name'=>'65W GaN Fast Charger USB-C',        'slug'=>'gan-charger-65w',    'price'=>1999,  'original_price'=>null, 'rating'=>4.9, 'reviews'=>1205,'badge'=>'Best Seller','image'=>null],
    ['id'=>7, 'name'=>'Wireless Gaming Mouse 26K DPI',     'slug'=>'gaming-mouse-26k',   'price'=>3499,  'original_price'=>4299, 'rating'=>4.7, 'reviews'=>456, 'badge'=>'Sale',    'image'=>null],
    ['id'=>8, 'name'=>'Portable SSD 1TB NVMe USB-C',      'slug'=>'portable-ssd-1tb',   'price'=>5999,  'original_price'=>null, 'rating'=>4.8, 'reviews'=>234, 'badge'=>'New',     'image'=>null],
];

$specs = ['Bluetooth 5.3', 'USB-C PD 3.1', 'Wi-Fi 7', 'DDR5 RAM', 'PCIe Gen 5', 'OLED 4K 120Hz', 'ANC 45dB', 'IP68 Rated', '100W Charging', 'Thunderbolt 4'];
?>

<!-- ── 1. BENTO HERO — multi-card mosaic instead of text+image split ──── -->
<section class="tp-hero">
    <div class="container">
        <div class="tp-bento" data-animate>
            <!-- Main hero card — spans 2 cols, 2 rows -->
            <div class="tp-bento__card tp-bento__card--hero">
                <span class="tp-bento__badge">// NEW DROP</span>
                <h1 class="tp-bento__heading">Power up.<br><span>Level up.</span></h1>
                <p class="tp-bento__sub">The latest tech, same-day dispatch.</p>
                <a href="<?= url('products') ?>" class="btn btn--primary btn--lg">Shop now</a>
            </div>

            <!-- Featured product card -->
            <div class="tp-bento__card tp-bento__card--product">
                <div class="tp-bento__product-img">
                    <svg viewBox="0 0 160 160" fill="none"><rect width="160" height="160" rx="12" fill="#1E293B"/><circle cx="80" cy="70" r="30" fill="#334155"/><rect x="50" y="110" width="60" height="8" rx="4" fill="#334155"/></svg>
                </div>
                <span class="tp-bento__product-name"><?= e($products[0]['name']) ?></span>
                <span class="tp-bento__product-price"><?= money($products[0]['price']) ?></span>
            </div>

            <!-- Stats card -->
            <div class="tp-bento__card tp-bento__card--stat">
                <span class="tp-bento__stat-value">15K+</span>
                <span class="tp-bento__stat-label">Products available</span>
            </div>

            <!-- Delivery card -->
            <div class="tp-bento__card tp-bento__card--info">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                <span>Same-day<br>dispatch</span>
            </div>

            <!-- Warranty card -->
            <div class="tp-bento__card tp-bento__card--info">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>1-Year<br>warranty</span>
            </div>
        </div>
    </div>
</section>

<!-- ── 2. SCROLLING SPECS TICKER ─────────────────────────────────────── -->
<div class="tp-ticker">
    <div class="tp-ticker__track">
        <?php foreach ([...$specs, ...$specs] as $spec): ?>
        <span class="tp-ticker__item">
            <svg width="8" height="8" viewBox="0 0 8 8" fill="var(--color-cta)"><circle cx="4" cy="4" r="4"/></svg>
            <?= e($spec) ?>
        </span>
        <?php endforeach ?>
    </div>
</div>

<!-- ── 3. PRODUCT SPOTLIGHT — one big product + details ──────────────── -->
<section class="tp-spotlight">
    <div class="container">
        <div class="tp-spotlight__grid" data-animate>
            <div class="tp-spotlight__visual">
                <svg viewBox="0 0 500 400" fill="none"><rect width="500" height="400" rx="16" fill="#0F172A"/><circle cx="250" cy="180" r="80" fill="#1E293B"/><rect x="170" y="300" width="160" height="12" rx="6" fill="#1E293B"/></svg>
            </div>
            <div class="tp-spotlight__info">
                <span class="tp-spotlight__label">Featured Product</span>
                <h2 class="tp-spotlight__name"><?= e($products[1]['name']) ?></h2>
                <p class="tp-spotlight__desc">15.6" 4K OLED display, Intel i7-14700H, 16GB DDR5, 512GB NVMe SSD, Thunderbolt 4, all-day battery.</p>
                <div class="tp-spotlight__specs">
                    <span>4K OLED</span><span>i7-14700H</span><span>16GB DDR5</span><span>Thunderbolt 4</span>
                </div>
                <div class="tp-spotlight__price">
                    <span class="tp-spotlight__price-now"><?= money($products[1]['price']) ?></span>
                </div>
                <a href="<?= url('product/' . $products[1]['slug']) ?>" class="btn btn--primary btn--lg">View details</a>
            </div>
        </div>
    </div>
</section>

<!-- ── 4. TRENDING PRODUCTS — standard grid ──────────────────────────── -->
<section class="section section--gray" style="padding: var(--space-16) 0;">
    <div class="container">
        <div class="section-header">
            <div>
                <h2 class="section-title">Trending Tech</h2>
                <p class="section-sub">Most popular this week</p>
            </div>
            <a href="<?= url('products') ?>" class="section-link">View all <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h10M9 4l4 4-4 4"/></svg></a>
        </div>
        <div class="product-grid" data-animate-stagger>
            <?php foreach (array_slice($products, 2) as $p): ?>
            <?php require THEMES . '/default/components/product-card.php'; ?>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- ── 5. COMMUNITY CTA ──────────────────────────────────────────────── -->
<section class="tp-cta">
    <div class="container" data-animate>
        <div class="tp-cta__inner">
            <div>
                <h2 class="tp-cta__heading">Join 80,000+ tech enthusiasts</h2>
                <p class="tp-cta__sub">Early access to deals, reviews, and member pricing.</p>
            </div>
            <a href="<?= url('register') ?>" class="btn btn--primary btn--lg">Create free account</a>
        </div>
    </div>
</section>
