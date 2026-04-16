<?php
$recentOrders = [
    ['id'=>'#ORD-2847', 'date'=>'12 Apr 2026', 'items'=>3, 'total'=>6947, 'status'=>'Delivered'],
    ['id'=>'#ORD-2831', 'date'=>'05 Apr 2026', 'items'=>1, 'total'=>2499, 'status'=>'Shipped'],
    ['id'=>'#ORD-2819', 'date'=>'28 Mar 2026', 'items'=>2, 'total'=>1848, 'status'=>'Delivered'],
];

ob_start();
?>
<div class="account-content">
    <h1 class="account-content__title">Account Overview</h1>

    <!-- Stats row -->
    <div class="account-stats">
        <div class="account-stat">
            <div class="account-stat__value">12</div>
            <div class="account-stat__label">Total Orders</div>
        </div>
        <div class="account-stat">
            <div class="account-stat__value">3</div>
            <div class="account-stat__label">Wishlist Items</div>
        </div>
        <div class="account-stat">
            <div class="account-stat__value">2</div>
            <div class="account-stat__label">Saved Addresses</div>
        </div>
        <div class="account-stat">
            <div class="account-stat__value">₹820</div>
            <div class="account-stat__label">Reward Points</div>
        </div>
    </div>

    <!-- Recent orders -->
    <div class="account-section">
        <div class="account-section__header">
            <h2 class="account-section__title">Recent Orders</h2>
            <a href="<?= url('account/orders') ?>" class="section-link">View all</a>
        </div>

        <div class="orders-table">
            <div class="orders-table__head">
                <span>Order</span>
                <span>Date</span>
                <span>Items</span>
                <span>Total</span>
                <span>Status</span>
            </div>
            <?php foreach ($recentOrders as $order): ?>
            <div class="orders-table__row">
                <span class="orders-table__id"><?= e($order['id']) ?></span>
                <span><?= e($order['date']) ?></span>
                <span><?= $order['items'] ?> items</span>
                <span><?= money($order['total']) ?></span>
                <span>
                    <span class="status-badge status-badge--<?= strtolower($order['status']) ?>">
                        <?= e($order['status']) ?>
                    </span>
                </span>
            </div>
            <?php endforeach ?>
        </div>
    </div>

    <!-- Profile summary -->
    <div class="account-section">
        <div class="account-section__header">
            <h2 class="account-section__title">Profile</h2>
            <a href="#" class="section-link">Edit</a>
        </div>
        <div class="profile-summary">
            <div class="profile-summary__row"><span>Name</span><strong>Tarun Chauhan</strong></div>
            <div class="profile-summary__row"><span>Email</span><strong>hello@example.com</strong></div>
            <div class="profile-summary__row"><span>Phone</span><strong>+91 98765 43210</strong></div>
            <div class="profile-summary__row"><span>Member since</span><strong>January 2025</strong></div>
        </div>
    </div>
</div>
<?php
$accountContent = ob_get_clean();
$accountPage = 'dashboard';
require __DIR__ . '/../../partials/account-layout.php';
