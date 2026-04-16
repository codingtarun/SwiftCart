<?php
$wishlistItems = [
    ['id'=>2,  'name'=>'Premium Cotton Kurta Set',   'slug'=>'cotton-kurta-set',  'price'=>1299, 'original_price'=>null, 'rating'=>4.8, 'reviews'=>64,  'badge'=>'New',  'image'=>null],
    ['id'=>6,  'name'=>'Smart LED Desk Lamp',         'slug'=>'smart-desk-lamp',   'price'=>2499, 'original_price'=>null, 'rating'=>4.4, 'reviews'=>52,  'badge'=>'New',  'image'=>null],
    ['id'=>12, 'name'=>'Essential Oil Diffuser 500ml','slug'=>'oil-diffuser',      'price'=>1499, 'original_price'=>1999, 'rating'=>4.3, 'reviews'=>156, 'badge'=>'Sale', 'image'=>null],
];

ob_start();
?>
<div class="account-content">
    <h1 class="account-content__title">My Wishlist <span class="account-content__count"><?= count($wishlistItems) ?> items</span></h1>

    <?php if (empty($wishlistItems)): ?>
    <div class="account-empty">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" opacity=".3">
            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
        </svg>
        <p>Your wishlist is empty</p>
        <a href="<?= url('products') ?>" class="btn btn--primary">Browse Products</a>
    </div>
    <?php else: ?>
    <div class="product-grid">
        <?php foreach ($wishlistItems as $p): ?>
        <?php require __DIR__ . '/../../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
    <?php endif ?>
</div>
<?php
$accountContent = ob_get_clean();
$accountPage = 'wishlist';
require __DIR__ . '/../../partials/account-layout.php';
