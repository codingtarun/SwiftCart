<?php
$orders = [
    ['id'=>'#ORD-2847', 'date'=>'12 Apr 2026', 'items'=>3, 'total'=>6947,  'status'=>'Delivered', 'products'=>'Headphones, Water Bottle, Green Tea'],
    ['id'=>'#ORD-2831', 'date'=>'05 Apr 2026', 'items'=>1, 'total'=>2499,  'status'=>'Shipped',   'products'=>'Smart LED Desk Lamp'],
    ['id'=>'#ORD-2819', 'date'=>'28 Mar 2026', 'items'=>2, 'total'=>1848,  'status'=>'Delivered', 'products'=>'Yoga Mat, Leather Wallet'],
    ['id'=>'#ORD-2801', 'date'=>'15 Mar 2026', 'items'=>1, 'total'=>1299,  'status'=>'Delivered', 'products'=>'Cotton Kurta Set'],
    ['id'=>'#ORD-2788', 'date'=>'01 Mar 2026', 'items'=>4, 'total'=>9845,  'status'=>'Delivered', 'products'=>'Bluetooth Speaker + 3 more'],
];

ob_start();
?>
<div class="account-content">
    <h1 class="account-content__title">My Orders</h1>

    <div class="orders-table orders-table--full">
        <div class="orders-table__head">
            <span>Order</span>
            <span>Date</span>
            <span>Products</span>
            <span>Total</span>
            <span>Status</span>
            <span></span>
        </div>
        <?php foreach ($orders as $order): ?>
        <div class="orders-table__row">
            <span class="orders-table__id"><?= e($order['id']) ?></span>
            <span class="orders-table__date"><?= e($order['date']) ?></span>
            <span class="orders-table__products"><?= e($order['products']) ?></span>
            <span><?= money($order['total']) ?></span>
            <span>
                <span class="status-badge status-badge--<?= strtolower($order['status']) ?>">
                    <?= e($order['status']) ?>
                </span>
            </span>
            <span><a href="#" class="orders-table__view">View →</a></span>
        </div>
        <?php endforeach ?>
    </div>

    <div class="pagination" style="margin-top:24px;">
        <a href="#" class="pagination__btn pagination__btn--disabled">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M10 3L5 8l5 5"/></svg>
        </a>
        <a href="#" class="pagination__num pagination__num--active">1</a>
        <a href="#" class="pagination__num">2</a>
        <a href="#" class="pagination__btn">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 3l5 5-5 5"/></svg>
        </a>
    </div>
</div>
<?php
$accountContent = ob_get_clean();
$accountPage = 'orders';
require __DIR__ . '/../../partials/account-layout.php';
