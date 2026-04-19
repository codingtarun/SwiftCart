<?php
/**
 * Product detail page — Maison Eden PDP
 * Placeholder data; replace with DB query once models are wired.
 */

$product = [
    'id'        => 2,
    'name'      => 'Terra Vessel №04',
    'italic'    => 'Vessel №04',
    'slug'      => 'terra-vessel-04',
    'price'     => 96,
    'currency'  => 'USD',
    'tag'       => 'Edition of 40',
    'category'  => 'Ceramics',
    'origin'    => 'Oaxaca, MX',
    'materials' => 'Red earthenware',
    'desc'      => 'Hand-thrown from a grogged red clay, pit-fired and finished unglazed. Each piece carries the maker\'s thumbprint. Made by Ana Moreno in the hills outside Oaxaca.',
    'colors'    => ['#B8542B', '#8B5A3C', '#1A1814'],
    'sizes'     => ['Small', 'Medium', 'Large'],
    'images'    => [null, null, null, null],
    'stock_note'=> '23 of 40 remain',
];

$related = [
    ['id'=>1,'name'=>'Linen Sorrento',   'italic'=>'Sorrento',    'slug'=>'linen-sorrento',  'price'=>184,'currency'=>'USD','tag'=>'New',   'category'=>'Throws & Textiles','origin'=>'Puglia, IT',    'image'=>null,'image_hover'=>null],
    ['id'=>5,'name'=>'Etna Glass Carafe','italic'=>'Etna Carafe', 'slug'=>'etna-carafe',     'price'=>128,'currency'=>'USD','tag'=>null,    'category'=>'Tableware',        'origin'=>'Murano, IT',    'image'=>null,'image_hover'=>null],
    ['id'=>4,'name'=>'Bergamot & Fig',   'italic'=>'Bergamot & Fig','slug'=>'bergamot-fig',  'price'=>48, 'currency'=>'USD','tag'=>'Bestseller','category'=>'Apothecary',   'origin'=>'Cornwall, UK',  'image'=>null,'image_hover'=>null],
    ['id'=>6,'name'=>'Atelier Apron',    'italic'=>'Atelier',     'slug'=>'atelier-apron',   'price'=>78, 'currency'=>'USD','tag'=>null,    'category'=>'Workwear',         'origin'=>'Okayama, JP',   'image'=>null,'image_hover'=>null],
];

$pageTitle = e($product['name']);
?>

<!-- ── PDP ───────────────────────────────────────────────────── -->
<div class="pdp">

    <!-- Gallery -->
    <div class="pdp-gallery" data-pdp-gallery>

        <div class="pdp-img-main" data-pdp-main
             <?= !empty($product['images'][0]) ? 'style="background-image:url(' . e($product['images'][0]) . ')"' : '' ?>>
        </div>

        <div class="pdp-thumbs">
            <?php foreach ($product['images'] as $i => $img): ?>
            <div class="pdp-thumb<?= $i === 0 ? ' active' : '' ?>"
                 data-pdp-thumb
                 data-img="<?= e($img ?? '') ?>"
                 <?= $img ? 'style="background-image:url(' . e($img) . ')"' : '' ?>
                 role="button" tabindex="0"
                 aria-label="View image <?= $i + 1 ?>">
            </div>
            <?php endforeach ?>
        </div>

    </div>

    <!-- Info panel -->
    <div class="pdp-info">

        <div class="pdp-bread">
            <a href="<?= url() ?>">Index</a>
            <span class="sep">/</span>
            <a href="<?= url('products') ?>">Objects</a>
            <span class="sep">/</span>
            <span><?= e($product['category']) ?></span>
        </div>

        <h1 class="pdp-name">
            <?= e(implode(' ', array_slice(explode(' ', $product['name']), 0, -1))) ?>
            <span class="it"><?= e(explode(' ', $product['italic'])[ count(explode(' ', $product['italic'])) - 1 ]) ?></span>
        </h1>

        <div class="pdp-sub"><?= e(strtolower($product['category'])) ?> · <?= e($product['origin']) ?></div>

        <div class="pdp-row">
            <span class="lbl">Price</span>
            <span class="val"><?= e($product['currency']) ?> <?= e($product['price']) ?></span>
        </div>
        <div class="pdp-row bot">
            <span class="lbl">Stock</span>
            <span class="val" style="font-size:16px;font-family:var(--serif);font-style:italic;color:var(--ink-soft)">
                <?= e($product['stock_note']) ?>
            </span>
        </div>

        <!-- Colour swatches -->
        <?php if (!empty($product['colors'])): ?>
        <div class="pdp-section" data-pdp-option="color">
            <div class="head">
                <span>Finish</span>
                <span><?= count($product['colors']) ?> options</span>
            </div>
            <div class="swatches">
                <?php foreach ($product['colors'] as $i => $color): ?>
                <div class="swatch<?= $i === 0 ? ' active' : '' ?>"
                     data-swatch="<?= e($color) ?>"
                     style="background:<?= e($color) ?>"
                     role="button" tabindex="0"
                     aria-label="Colour <?= $i + 1 ?>">
                </div>
                <?php endforeach ?>
            </div>
        </div>
        <?php endif ?>

        <!-- Sizes -->
        <?php if (!empty($product['sizes'])): ?>
        <div class="pdp-section" data-pdp-option="size">
            <div class="head">
                <span>Size</span>
                <span>Guide →</span>
            </div>
            <div class="sizes">
                <?php foreach ($product['sizes'] as $i => $size): ?>
                <button class="size-btn<?= $i === 0 ? ' active' : '' ?>"
                        data-size="<?= e($size) ?>">
                    <?= e($size) ?>
                </button>
                <?php endforeach ?>
            </div>
        </div>
        <?php endif ?>

        <!-- Add to basket -->
        <div class="pdp-add">
            <div class="pdp-qty">
                <button data-qty-dec aria-label="Decrease quantity">−</button>
                <span data-qty-val>1</span>
                <button data-qty-inc aria-label="Increase quantity">+</button>
            </div>
            <button class="pdp-add-btn"
                    data-add-to-cart="<?= e($product['id']) ?>"
                    data-product-name="<?= e($product['italic']) ?>"
                    data-product-price="<?= e($product['price']) ?>">
                <span>Add to basket</span>
                <span><?= e($product['currency']) ?> <?= e($product['price']) ?></span>
            </button>
        </div>

        <p class="pdp-desc"><?= e($product['desc']) ?></p>

        <div class="pdp-features">
            <div class="pdp-feature">
                <div class="h">Origin</div>
                <div class="v"><?= e($product['origin']) ?></div>
            </div>
            <div class="pdp-feature">
                <div class="h">Material</div>
                <div class="v"><?= e($product['materials']) ?></div>
            </div>
            <div class="pdp-feature">
                <div class="h">Ships in</div>
                <div class="v">3–5 days</div>
            </div>
        </div>

    </div>

</div>

<!-- ── RELATED ───────────────────────────────────────────────── -->
<section class="section">
    <div class="section-head">
        <div class="num">§ — Also in the room</div>
        <div class="title">You might <span class="it">notice</span></div>
        <div class="meta">Curator's pairings</div>
    </div>
    <div class="grid-4">
        <?php foreach ($related as $p): ?>
        <?php require __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
</section>
