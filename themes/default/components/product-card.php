<?php
/**
 * Product Card Component
 * Expects $p array with: id, name, slug, price, original_price, rating, reviews, badge, image
 */
$discount = ($p['original_price'] && $p['original_price'] > $p['price'])
    ? round((1 - $p['price'] / $p['original_price']) * 100)
    : null;

$stars = round($p['rating'] * 2) / 2; // round to nearest 0.5
?>
<div class="product-card">

    <!-- Image -->
    <a href="<?= url('product/' . $p['slug']) ?>" class="product-card__image-link">
        <div class="product-card__image">
            <?php if ($p['image']): ?>
                <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy" width="400" height="400">
            <?php else: ?>
                <!-- Placeholder image -->
                <div class="product-card__img-placeholder">
                    <svg viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width="1">
                        <rect x="10" y="10" width="60" height="60" rx="6" stroke-opacity="0.2"/>
                        <circle cx="30" cy="30" r="8" stroke-opacity="0.25"/>
                        <path d="M10 55l18-16 12 12 10-10 20 15" stroke-opacity="0.2"/>
                    </svg>
                </div>
            <?php endif ?>

            <!-- Badges -->
            <div class="product-card__badges">
                <?php if ($p['badge']): ?>
                <span class="product-badge product-badge--<?= strtolower(e($p['badge'])) ?>">
                    <?= e($p['badge']) ?>
                </span>
                <?php endif ?>
                <?php if ($discount): ?>
                <span class="product-badge product-badge--sale">-<?= $discount ?>%</span>
                <?php endif ?>
            </div>

            <!-- Quick actions -->
            <div class="product-card__actions">
                <button class="product-action-btn" aria-label="Add to wishlist"
                        data-wishlist="<?= e($p['id']) ?>">
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M8 14s-6-3.5-6-7.5a3.5 3.5 0 0 1 6-2.45A3.5 3.5 0 0 1 14 6.5C14 10.5 8 14 8 14z"/>
                    </svg>
                </button>
                <button class="product-action-btn" aria-label="Quick view"
                        data-quickview="<?= e($p['id']) ?>">
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="8" cy="8" r="3"/><path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5-7-5-7-5z"/>
                    </svg>
                </button>
            </div>
        </div>
    </a>

    <!-- Info -->
    <div class="product-card__body">
        <a href="<?= url('product/' . $p['slug']) ?>" class="product-card__name">
            <?= e($p['name']) ?>
        </a>

        <!-- Star rating -->
        <div class="product-card__rating">
            <div class="stars" aria-label="Rated <?= $p['rating'] ?> out of 5">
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
            <span class="product-card__review-count">(<?= $p['reviews'] ?>)</span>
        </div>

        <!-- Price -->
        <div class="product-card__pricing">
            <span class="product-card__price"><?= money($p['price']) ?></span>
            <?php if ($p['original_price']): ?>
            <span class="product-card__original"><?= money($p['original_price']) ?></span>
            <?php endif ?>
        </div>
    </div>

    <!-- Add to cart -->
    <div class="product-card__footer">
        <button class="btn btn--primary btn--full"
                data-add-to-cart="<?= e($p['id']) ?>"
                data-product-name="<?= e($p['name']) ?>"
                data-product-price="<?= e($p['price']) ?>">
            Add to cart
        </button>
    </div>

</div>
