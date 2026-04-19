<?php
/**
 * Product detail page — Maison Eden PDP layout
 * Placeholder data; replace with DB query once models are wired.
 */

$product = [
    'id'             => 1,
    'name'           => 'Handthrown Bowl, Smoke',
    'slug'           => 'bowl-smoke',
    'price'          => 6200,
    'original_price' => 7800,
    'badge'          => 'Edition',
    'sku'            => 'HB-SM-001',
    'stock'          => 8,
    'description'    => 'Each bowl is thrown by hand in our partner studio in Oaxaca. No two are alike — the smoke-firing process creates unpredictable surface variations that deepen with use and age. Intended for daily life.',
    'details'        => [
        'Dimensions'  => '∅ 18 cm × 7 cm h',
        'Material'    => 'Stoneware, smoke-fired',
        'Origin'      => 'Oaxaca, Mexico',
        'Finish'      => 'Natural, unglazed interior',
        'Care'        => 'Hand wash only',
    ],
    'sizes'          => [],
    'colors'         => ['Smoke', 'Ash', 'Bone'],
    'images'         => [null, null, null, null],
    'category'       => 'Table',
    'category_slug'  => 'table',
];

$related = [
    ['id'=>6, 'name'=>'Marble Coaster Set',  'slug'=>'marble-coasters',  'price'=>4800, 'original_price'=>6000, 'badge'=>'Sale', 'image'=>null,'image_hover'=>null],
    ['id'=>7, 'name'=>'Wax Taper Bundle',    'slug'=>'wax-tapers',       'price'=>2200, 'original_price'=>null, 'badge'=>null,   'image'=>null,'image_hover'=>null],
    ['id'=>8, 'name'=>'Glass Bud Vase',      'slug'=>'glass-bud-vase',   'price'=>3600, 'original_price'=>null, 'badge'=>'New',  'image'=>null,'image_hover'=>null],
    ['id'=>9, 'name'=>'Ceramic Pour-Over',   'slug'=>'ceramic-pour-over','price'=>7200, 'original_price'=>null, 'badge'=>null,   'image'=>null,'image_hover'=>null],
];

$pageTitle = e($product['name']);

$discount = $product['original_price'] && $product['original_price'] > $product['price']
    ? round((1 - $product['price'] / $product['original_price']) * 100)
    : null;
?>

<!-- ── PDP ───────────────────────────────────────────────────────── -->
<section class="pdp">

    <!-- Gallery -->
    <div class="pdp-gallery" data-pdp-gallery>

        <div class="pdp-thumbs" role="list">
            <?php foreach ($product['images'] as $i => $img): ?>
            <button class="pdp-thumb<?= $i === 0 ? ' is-active' : '' ?>"
                    data-pdp-thumb
                    data-img="<?= e($img ?? '') ?>"
                    aria-label="View image <?= $i + 1 ?>"
                    role="listitem">
                <div class="thumb-placeholder"></div>
            </button>
            <?php endforeach ?>
        </div>

        <div class="pdp-main" data-pdp-main>
            <div class="main-placeholder" aria-hidden="true"></div>
            <?php if (!empty($product['badge'])): ?>
            <span class="badge pdp-badge"><?= e($product['badge']) ?></span>
            <?php endif ?>
        </div>

    </div>

    <!-- Info panel -->
    <div class="pdp-info">

        <nav class="pdp-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url() ?>">Home</a>
            <span aria-hidden="true">/</span>
            <a href="<?= url('products?tag=' . urlencode(strtolower($product['category']))) ?>">
                <?= e($product['category']) ?>
            </a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= e($product['name']) ?></span>
        </nav>

        <h1 class="pdp-name"><?= e($product['name']) ?></h1>

        <div class="pdp-price">
            <span class="pdp-price-now"><?= money($product['price']) ?></span>
            <?php if ($product['original_price']): ?>
            <span class="pdp-price-was"><?= money($product['original_price']) ?></span>
            <?php endif ?>
            <?php if ($discount): ?>
            <span class="badge badge--sale">−<?= $discount ?>%</span>
            <?php endif ?>
        </div>

        <p class="pdp-desc"><?= e($product['description']) ?></p>

        <!-- Colour selector -->
        <?php if (!empty($product['colors'])): ?>
        <div class="pdp-option" data-pdp-option="color">
            <div class="pdp-option-label">
                Finish: <strong data-selected-color><?= e($product['colors'][0]) ?></strong>
            </div>
            <div class="pdp-swatches">
                <?php foreach ($product['colors'] as $i => $color): ?>
                <button class="swatch<?= $i === 0 ? ' is-active' : '' ?>"
                        data-swatch="<?= e($color) ?>"
                        aria-label="<?= e($color) ?>"
                        aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
                    <?= e($color) ?>
                </button>
                <?php endforeach ?>
            </div>
        </div>
        <?php endif ?>

        <!-- Size selector -->
        <?php if (!empty($product['sizes'])): ?>
        <div class="pdp-option" data-pdp-option="size">
            <div class="pdp-option-label">Size</div>
            <div class="pdp-sizes">
                <?php foreach ($product['sizes'] as $i => $size): ?>
                <button class="size-btn<?= $i === 0 ? ' is-active' : '' ?>"
                        data-size="<?= e($size) ?>"
                        aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
                    <?= e($size) ?>
                </button>
                <?php endforeach ?>
            </div>
        </div>
        <?php endif ?>

        <!-- Add to cart -->
        <button class="pdp-atc"
                data-add-to-cart="<?= e($product['id']) ?>"
                data-product-name="<?= e($product['name']) ?>"
                data-product-price="<?= e($product['price']) ?>"
                <?= $product['stock'] === 0 ? 'disabled aria-disabled="true"' : '' ?>>
            <?= $product['stock'] === 0 ? 'Out of stock' : 'Add to cart' ?>
        </button>

        <?php if ($product['stock'] > 0 && $product['stock'] <= 5): ?>
        <p class="pdp-stock-warn">Only <?= $product['stock'] ?> left</p>
        <?php endif ?>

        <!-- Details accordion -->
        <details class="pdp-details">
            <summary>Details &amp; care</summary>
            <dl>
                <?php foreach ($product['details'] as $label => $value): ?>
                <dt><?= e($label) ?></dt>
                <dd><?= e($value) ?></dd>
                <?php endforeach ?>
            </dl>
        </details>

    </div>

</section>

<!-- ── RELATED ───────────────────────────────────────────────────── -->
<section class="section-gap">
    <div class="section-head">
        <div class="section-label">You may also like</div>
        <h2 class="section-title">From the same room</h2>
    </div>
    <div class="grid-4">
        <?php foreach ($related as $p): ?>
        <?php require __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
</section>
