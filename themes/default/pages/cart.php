<?php
$cartItems = [
    ['id'=>1, 'name'=>'Wireless Noise-Cancelling Headphones', 'slug'=>'wireless-headphones', 'price'=>4999, 'qty'=>1, 'image'=>null],
    ['id'=>3, 'name'=>'Stainless Steel Water Bottle 1L',      'slug'=>'steel-water-bottle',  'price'=>599,  'qty'=>2, 'image'=>null],
    ['id'=>7, 'name'=>'Organic Green Tea 100g',               'slug'=>'organic-green-tea',   'price'=>349,  'qty'=>1, 'image'=>null],
];

$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cartItems));
$shipping = $subtotal >= 999 ? 0 : 99;
$total    = $subtotal + $shipping;
?>

<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container">
        <nav class="breadcrumb"><a href="<?= url() ?>">Home</a><span>/</span><span>Cart</span></nav>
    </div>
</div>

<div class="container cart-layout">

    <!-- ── ITEMS ───────────────────────────────────────────────────────── -->
    <div class="cart-items-col">

        <?php if (empty($cartItems)): ?>
        <!-- Empty cart state -->
        <div class="cart-empty">
            <svg class="cart-empty__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                <path d="M3 6h18"/>
                <path d="M16 10a4 4 0 01-8 0"/>
            </svg>
            <h1 class="cart-empty__title">Your cart is empty</h1>
            <p class="cart-empty__text">Looks like you haven't added anything yet. Browse our products and find something you love.</p>
            <div class="cart-empty__actions">
                <a href="<?= url('products') ?>" class="btn btn--primary btn--lg">Start shopping</a>
                <a href="<?= url('account/wishlist') ?>" class="btn btn--secondary btn--lg">View wishlist</a>
            </div>
        </div>
        <?php else: ?>

        <h1 class="cart-title">Your Cart <span class="cart-title__count"><?= count($cartItems) ?> items</span></h1>

        <div class="cart-table">
            <div class="cart-table__header">
                <span>Product</span>
                <span>Price</span>
                <span>Qty</span>
                <span>Total</span>
            </div>

            <?php foreach ($cartItems as $item): ?>
            <div class="cart-table__row" data-cart-row="<?= e($item['id']) ?>">
                <!-- Image + name -->
                <div class="cart-table__product">
                    <a href="<?= url('product/' . $item['slug']) ?>" class="cart-table__img">
                        <svg viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width="1" opacity=".3">
                            <rect x="10" y="10" width="60" height="60" rx="4"/>
                            <circle cx="30" cy="30" r="10"/>
                            <path d="M10 55l18-16 12 12 10-10 20 15"/>
                        </svg>
                    </a>
                    <div class="cart-table__product-info">
                        <a href="<?= url('product/' . $item['slug']) ?>" class="cart-table__product-name">
                            <?= e($item['name']) ?>
                        </a>
                        <button class="cart-table__remove"
                                data-remove-from-cart="<?= e($item['id']) ?>"
                                data-product-name="<?= e($item['name']) ?>">
                            Remove
                        </button>
                    </div>
                </div>
                <!-- Price -->
                <div class="cart-table__price"><?= money($item['price']) ?></div>
                <!-- Qty -->
                <div class="cart-table__qty">
                    <div class="product-info__qty product-info__qty--sm">
                        <button class="qty-btn" aria-label="Decrease">−</button>
                        <input type="number" class="qty-input" value="<?= $item['qty'] ?>" min="1" aria-label="Quantity">
                        <button class="qty-btn" aria-label="Increase">+</button>
                    </div>
                </div>
                <!-- Total -->
                <div class="cart-table__total"><?= money($item['price'] * $item['qty']) ?></div>
            </div>
            <?php endforeach ?>
        </div>

        <div class="cart-actions">
            <a href="<?= url('products') ?>" class="btn btn--secondary">← Continue shopping</a>
        </div>
    </div>

    <!-- ── ORDER SUMMARY ───────────────────────────────────────────────── -->
    <div class="cart-summary-col">
        <div class="order-summary">
            <h2 class="order-summary__title">Order Summary</h2>

            <div class="order-summary__row">
                <span>Subtotal</span>
                <span><?= money($subtotal) ?></span>
            </div>
            <div class="order-summary__row">
                <span>Shipping</span>
                <span><?= $shipping === 0 ? '<span class="text-green">Free</span>' : money($shipping) ?></span>
            </div>
            <?php if ($shipping > 0): ?>
            <p class="order-summary__shipping-note">
                Add <?= money(999 - $subtotal) ?> more for free shipping
            </p>
            <?php endif ?>

            <!-- Coupon -->
            <div class="order-summary__coupon">
                <input type="text" class="order-summary__coupon-input" placeholder="Coupon code">
                <button class="btn btn--secondary btn--sm">Apply</button>
            </div>

            <div class="order-summary__divider"></div>

            <div class="order-summary__row order-summary__row--total">
                <span>Total</span>
                <span><?= money($total) ?></span>
            </div>

            <a href="<?= url('checkout') ?>" class="btn btn--primary btn--full btn--lg" style="margin-top:16px;">
                Proceed to Checkout
            </a>

            <div class="order-summary__trust">
                <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M8 1l1.5 3 3.5.5-2.5 2.4.6 3.4L8 9l-3.1 1.3.6-3.4L3 4.5 6.5 4z"/>
                </svg>
                Secure &amp; encrypted checkout
            </div>
        </div>
    </div>

    <?php endif ?>

</div>
