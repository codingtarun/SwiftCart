<?php
/**
 * Product Card Component — Maison Eden
 * Expects $p array with: id, name, slug, price, original_price, badge, image, image_hover
 */
$discount = ($p['original_price'] ?? null) && $p['original_price'] > $p['price']
    ? round((1 - $p['price'] / $p['original_price']) * 100)
    : null;
?>
<div class="card">

    <a href="<?= url('product/' . $p['slug']) ?>" class="card-img" tabindex="-1" aria-hidden="true">

        <?php if (!empty($p['image'])): ?>
            <img class="img-a" src="<?= e($p['image']) ?>"
                 alt="<?= e($p['name']) ?>" loading="lazy" width="600" height="750">
            <?php if (!empty($p['image_hover'])): ?>
            <img class="img-b" src="<?= e($p['image_hover']) ?>"
                 alt="" loading="lazy" width="600" height="750">
            <?php endif ?>
        <?php else: ?>
            <div class="card-img-placeholder"></div>
        <?php endif ?>

        <?php if (!empty($p['badge']) || $discount): ?>
        <div class="card-badges">
            <?php if (!empty($p['badge'])): ?>
            <span class="badge"><?= e($p['badge']) ?></span>
            <?php endif ?>
            <?php if ($discount): ?>
            <span class="badge badge--sale">−<?= $discount ?>%</span>
            <?php endif ?>
        </div>
        <?php endif ?>

    </a>

    <div class="card-info">
        <a href="<?= url('product/' . $p['slug']) ?>" class="card-name"><?= e($p['name']) ?></a>
        <div class="card-price">
            <?= money($p['price']) ?>
            <?php if (!empty($p['original_price'])): ?>
            <span class="card-was"><?= money($p['original_price']) ?></span>
            <?php endif ?>
        </div>
    </div>

    <button class="card-quick"
            data-add-to-cart="<?= e($p['id']) ?>"
            data-product-name="<?= e($p['name']) ?>"
            data-product-price="<?= e($p['price']) ?>">
        Add to cart
    </button>

</div>
