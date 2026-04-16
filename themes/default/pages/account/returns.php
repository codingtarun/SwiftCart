<?php
$returns = [
    ['id'=>'#RET-041', 'order'=>'#ORD-2801', 'product'=>'Cotton Kurta Set', 'date'=>'18 Mar 2026', 'reason'=>'Wrong size', 'status'=>'Refunded', 'amount'=>1299],
];

ob_start();
?>
<div class="account-content">
    <h1 class="account-content__title">My Returns</h1>

    <?php if (empty($returns)): ?>
    <div class="account-empty">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" opacity=".3">
            <path d="M2 8h10M6 4l-4 4 4 4"/><path d="M7 4h5a4 4 0 010 8h-2"/>
        </svg>
        <p>No return requests yet</p>
        <a href="<?= url('account/orders') ?>" class="btn btn--secondary">View Orders</a>
    </div>
    <?php else: ?>
    <div class="orders-table orders-table--full">
        <div class="orders-table__head">
            <span>Return ID</span>
            <span>Order</span>
            <span>Product</span>
            <span>Reason</span>
            <span>Amount</span>
            <span>Status</span>
        </div>
        <?php foreach ($returns as $ret): ?>
        <div class="orders-table__row">
            <span class="orders-table__id"><?= e($ret['id']) ?></span>
            <span><?= e($ret['order']) ?></span>
            <span><?= e($ret['product']) ?></span>
            <span class="orders-table__date"><?= e($ret['reason']) ?></span>
            <span><?= money($ret['amount']) ?></span>
            <span>
                <span class="status-badge status-badge--<?= strtolower($ret['status']) ?>">
                    <?= e($ret['status']) ?>
                </span>
            </span>
        </div>
        <?php endforeach ?>
    </div>

    <div class="account-info-box">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M8 7v4M8 5v.5"/></svg>
        Returns are processed within 5–7 business days. Refunds appear in your account within 3 working days after approval.
    </div>
    <?php endif ?>

    <div style="margin-top:24px;">
        <a href="<?= url('returns') ?>" class="section-link">Read our Returns Policy →</a>
    </div>
</div>
<?php
$accountContent = ob_get_clean();
$accountPage = 'returns';
require __DIR__ . '/../../partials/account-layout.php';
