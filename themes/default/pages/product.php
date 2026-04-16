<?php
// Dummy product data — replaced with DB query in Session 8
$product = [
    'id'             => 1,
    'name'           => 'Wireless Noise-Cancelling Headphones',
    'slug'           => 'wireless-headphones',
    'price'          => 4999,
    'original_price' => 6999,
    'rating'         => 4.5,
    'reviews'        => 128,
    'badge'          => 'Sale',
    'sku'            => 'WH-NC-001',
    'stock'          => 24,
    'description'    => 'Experience crystal-clear audio with our premium wireless noise-cancelling headphones. Featuring 40-hour battery life, Bluetooth 5.2, and adaptive noise cancellation technology that adjusts to your environment. The memory foam ear cushions ensure long-lasting comfort for extended wear.',
    'features'       => ['40-hour battery life', 'Bluetooth 5.2', 'Adaptive ANC', 'USB-C charging', 'Foldable design', 'Built-in mic'],
    'category'       => 'Electronics',
    'category_slug'  => 'electronics',
    'image'          => null,
];

$relatedProducts = [
    ['id'=>6, 'name'=>'Smart LED Desk Lamp',        'slug'=>'smart-desk-lamp',   'price'=>2499, 'original_price'=>null, 'rating'=>4.4, 'reviews'=>52,  'badge'=>'New',  'image'=>null],
    ['id'=>8, 'name'=>'Portable Bluetooth Speaker', 'slug'=>'bluetooth-speaker', 'price'=>1999, 'original_price'=>2799, 'rating'=>4.5, 'reviews'=>97,  'badge'=>'Sale', 'image'=>null],
    ['id'=>4, 'name'=>'Yoga Mat Anti-Slip 6mm',     'slug'=>'yoga-mat-6mm',      'price'=>999,  'original_price'=>null, 'rating'=>4.3, 'reviews'=>89,  'badge'=>null,   'image'=>null],
    ['id'=>2, 'name'=>'Premium Cotton Kurta Set',   'slug'=>'cotton-kurta-set',  'price'=>1299, 'original_price'=>null, 'rating'=>4.8, 'reviews'=>64,  'badge'=>'New',  'image'=>null],
];

$discount = round((1 - $product['price'] / $product['original_price']) * 100);
$stars    = round($product['rating'] * 2) / 2;
?>

<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url() ?>">Home</a>
            <span>/</span>
            <a href="<?= url('category/' . $product['category_slug']) ?>"><?= e($product['category']) ?></a>
            <span>/</span>
            <span><?= e($product['name']) ?></span>
        </nav>
    </div>
</div>

<!-- ── PRODUCT DETAIL ──────────────────────────────────────────────────────── -->
<div class="container product-detail">

    <!-- Gallery -->
    <div class="product-gallery">
        <div class="product-gallery__main" id="gallery-main">
            <div class="product-gallery__placeholder">
                <svg viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="400" height="400" fill="#F3F4F6"/>
                    <circle cx="200" cy="180" r="80" fill="#E5E7EB"/>
                    <rect x="130" y="270" width="140" height="12" rx="6" fill="#D1D5DB"/>
                    <rect x="150" y="292" width="100" height="10" rx="5" fill="#E5E7EB"/>
                </svg>
            </div>
            <?php if ($product['badge']): ?>
            <span class="product-badge product-badge--<?= strtolower(e($product['badge'])) ?>" style="position:absolute;top:16px;left:16px;">
                <?= e($product['badge']) ?>
            </span>
            <?php endif ?>
            <?php if ($discount): ?>
            <span class="product-badge product-badge--sale" style="position:absolute;top:16px;left:<?= $product['badge'] ? '72px' : '16px' ?>;">
                -<?= $discount ?>%
            </span>
            <?php endif ?>
        </div>

        <div class="product-gallery__thumbs">
            <?php for ($i = 0; $i < 4; $i++): ?>
            <button class="product-gallery__thumb <?= $i === 0 ? 'is-active' : '' ?>"
                    aria-label="Image <?= $i + 1 ?>">
                <svg viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width="1" opacity=".3">
                    <rect x="10" y="10" width="60" height="60" rx="4"/>
                    <circle cx="30" cy="30" r="10"/>
                    <path d="M10 55l18-16 12 12 10-10 20 15"/>
                </svg>
            </button>
            <?php endfor ?>
        </div>
    </div>

    <!-- Info -->
    <div class="product-info">

        <div class="product-info__meta">
            <a href="<?= url('category/' . $product['category_slug']) ?>" class="product-info__category">
                <?= e($product['category']) ?>
            </a>
            <span class="product-info__sku">SKU: <?= e($product['sku']) ?></span>
        </div>

        <h1 class="product-info__name"><?= e($product['name']) ?></h1>

        <!-- Rating row -->
        <div class="product-info__rating">
            <div class="stars" aria-label="Rated <?= $product['rating'] ?> out of 5">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?php if ($stars >= $i): ?>
                        <span class="star star--full">★</span>
                    <?php elseif ($stars >= $i - 0.5): ?>
                        <span class="star star--half">★</span>
                    <?php else: ?>
                        <span class="star star--empty">★</span>
                    <?php endif ?>
                <?php endfor ?>
            </div>
            <span class="product-info__review-link"><?= $product['reviews'] ?> reviews</span>
        </div>

        <!-- Price -->
        <div class="product-info__pricing">
            <span class="product-info__price"><?= money($product['price']) ?></span>
            <?php if ($product['original_price']): ?>
            <span class="product-info__original"><?= money($product['original_price']) ?></span>
            <span class="product-info__saving">You save <?= money($product['original_price'] - $product['price']) ?></span>
            <?php endif ?>
        </div>

        <p class="product-info__desc"><?= e($product['description']) ?></p>

        <!-- Features -->
        <ul class="product-info__features">
            <?php foreach ($product['features'] as $feat): ?>
            <li>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 8l4 4 8-8"/></svg>
                <?= e($feat) ?>
            </li>
            <?php endforeach ?>
        </ul>

        <!-- Stock -->
        <div class="product-info__stock">
            <span class="stock-dot stock-dot--in"></span>
            In stock · <?= $product['stock'] ?> units available
        </div>

        <!-- Actions -->
        <div class="product-info__actions">
            <div class="product-info__qty">
                <button class="qty-btn" data-qty="-" aria-label="Decrease">−</button>
                <input type="number" class="qty-input" value="1" min="1" max="<?= $product['stock'] ?>" aria-label="Quantity">
                <button class="qty-btn" data-qty="+" aria-label="Increase">+</button>
            </div>
            <button class="btn btn--primary btn--lg product-info__add-to-cart"
                    data-add-to-cart="<?= e($product['id']) ?>"
                    data-product-name="<?= e($product['name']) ?>"
                    data-product-price="<?= e($product['price']) ?>">
                Add to cart
            </button>
            <button class="btn btn--secondary btn--icon" aria-label="Add to wishlist"
                    data-wishlist="<?= e($product['id']) ?>">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M10 17s-7-4.5-7-9a4 4 0 0 1 7-2.65A4 4 0 0 1 17 8c0 4.5-7 9-7 9z"/>
                </svg>
            </button>
        </div>

        <!-- Trust badges -->
        <div class="product-info__trust">
            <span>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 1l1.5 3 3.5.5-2.5 2.4.6 3.4L8 9l-3.1 1.3.6-3.4L3 4.5 6.5 4z"/></svg>
                Genuine product
            </span>
            <span>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 12V4l6-2 6 2v8l-6 2-6-2z"/></svg>
                Free shipping over ₹999
            </span>
            <span>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8l4 4 8-8"/></svg>
                7-day easy returns
            </span>
        </div>
    </div>
</div>

<!-- ── PRODUCT TABS ─────────────────────────────────────────────────────────── -->
<div class="container" style="margin-top: 48px; margin-bottom: 48px;">
    <div class="product-tabs">
        <div class="product-tabs__nav">
            <button class="product-tabs__tab is-active" data-tab="description">Description</button>
            <button class="product-tabs__tab" data-tab="reviews">Reviews (<?= $product['reviews'] ?>)</button>
            <button class="product-tabs__tab" data-tab="shipping">Shipping</button>
        </div>

        <div class="product-tabs__body">
            <!-- Description tab -->
            <div class="product-tabs__panel is-active" id="tab-description">
                <p><?= e($product['description']) ?></p>
                <p>Compatible with iOS and Android devices. Includes 3.5mm audio cable, USB-C charging cable, and carrying pouch. Available in Midnight Black, Pearl White, and Navy Blue.</p>
                <h4>In the Box</h4>
                <ul>
                    <li>1 × Wireless Headphones</li>
                    <li>1 × USB-C Charging Cable (1m)</li>
                    <li>1 × 3.5mm Audio Cable (1.2m)</li>
                    <li>1 × Carrying Pouch</li>
                    <li>1 × User Guide</li>
                </ul>
            </div>

            <!-- Reviews tab (hidden) -->
            <div class="product-tabs__panel" id="tab-reviews" hidden>
                <div class="reviews-summary">
                    <div class="reviews-summary__score"><?= $product['rating'] ?><span>/5</span></div>
                    <div class="reviews-summary__stars">
                        <div class="stars" aria-label="<?= $product['rating'] ?> out of 5">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?= $stars >= $i ? 'star--full' : ($stars >= $i - 0.5 ? 'star--half' : 'star--empty') ?>">★</span>
                            <?php endfor ?>
                        </div>
                        <span>Based on <?= $product['reviews'] ?> reviews</span>
                    </div>
                </div>
                <p style="color: var(--text-secondary); font-size:14px;">Reviews will load from the database in a future session.</p>
            </div>

            <!-- Shipping tab (hidden) -->
            <div class="product-tabs__panel" id="tab-shipping" hidden>
                <p><strong>Standard Shipping (3–5 days)</strong> — Free on orders above ₹999</p>
                <p><strong>Express Shipping (1–2 days)</strong> — ₹149 flat</p>
                <p><strong>Same-day Delivery</strong> — Available in select metros for orders placed before 2 PM</p>
                <p>For detailed shipping information visit our <a href="<?= url('shipping') ?>">Shipping Info</a> page.</p>
            </div>
        </div>
    </div>
</div>

<!-- ── RELATED PRODUCTS ─────────────────────────────────────────────────────── -->
<section class="section section--gray">
    <div class="container">
        <div class="section-header">
            <div>
                <h2 class="section-title">You Might Also Like</h2>
                <p class="section-sub">More products you'll love</p>
            </div>
        </div>
        <div class="product-grid product-grid--4">
            <?php foreach ($relatedProducts as $p): ?>
            <?php require __DIR__ . '/../components/product-card.php'; ?>
            <?php endforeach ?>
        </div>
    </div>
</section>
