<?php
/**
 * Product Card — Maison Eden
 * Expects $p: id, name, italic, category, origin, price, currency, original_price, tag, image, image_hover
 */
$accentTags = ['New', 'Bestseller'];
$tagClass   = in_array($p['tag'] ?? '', $accentTags) ? 'card-tag accent' : 'card-tag';

$imgA = !empty($p['image'])       ? 'style="background-image:url(' . e($p['image']) . ')"'       : '';
$imgB = !empty($p['image_hover']) ? 'style="background-image:url(' . e($p['image_hover']) . ')"' : '';
?>
<article class="card">

    <a href="<?= url('product/' . $p['slug']) ?>" class="card-img" tabindex="-1">
        <div class="img-layer" <?= $imgA ?>></div>
        <div class="img-layer alt" <?= $imgB ?>></div>
        <?php if (!empty($p['tag'])): ?>
        <span class="<?= e($tagClass) ?>"><?= e($p['tag']) ?></span>
        <?php endif ?>
        <button class="card-quick"
                data-add-to-cart="<?= e($p['id']) ?>"
                data-product-name="<?= e($p['italic'] ?? $p['name']) ?>"
                data-product-price="<?= e($p['price']) ?>">
            <span>Add · <?= e($p['currency'] ?? '') ?> <?= e($p['price']) ?></span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="16" height="16"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
        </button>
    </a>

    <a href="<?= url('product/' . $p['slug']) ?>" class="card-meta">
        <div>
            <div class="card-name"><span class="it"><?= e($p['italic'] ?? $p['name']) ?></span></div>
            <div class="card-cat"><?= e($p['category'] ?? '') ?><?= !empty($p['origin']) ? ' · ' . e($p['origin']) : '' ?></div>
        </div>
        <div class="card-price">
            <?php if (!empty($p['currency'])): ?>
            <span class="currency"><?= e($p['currency']) ?></span>
            <?php endif ?>
            <?= e($p['price']) ?>
        </div>
    </a>

</article>
