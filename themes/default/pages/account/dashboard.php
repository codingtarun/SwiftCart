<?php
$recentOrders = [
    ['id' => '#ORD-2847', 'date' => '12 Apr 2026', 'items' => 3, 'total' => 694,  'status' => 'Delivered'],
    ['id' => '#ORD-2831', 'date' => '05 Apr 2026', 'items' => 1, 'total' => 249,  'status' => 'Shipped'],
    ['id' => '#ORD-2819', 'date' => '28 Mar 2026', 'items' => 2, 'total' => 184,  'status' => 'Delivered'],
];

ob_start();
?>
<div class="acct-head">
    <div class="hero-eyebrow">
        <span class="num">§ Overview</span>
        <span>Account · Issue Nº 07</span>
    </div>
    <h1 class="acct-title">Your <span class="it">room,</span> quietly kept.</h1>
    <p class="hero-lede" style="max-width:560px;">A summary of your correspondence with the atelier — recent issues, what you have set aside, and where we send them.</p>
</div>

<div class="acct-stats">
    <div class="acct-stat">
        <div class="label">Total issues</div>
        <div class="val">12</div>
    </div>
    <div class="acct-stat">
        <div class="label">Set aside</div>
        <div class="val">3</div>
    </div>
    <div class="acct-stat">
        <div class="label">Addresses</div>
        <div class="val">2</div>
    </div>
    <div class="acct-stat">
        <div class="label">Credit</div>
        <div class="val">USD 82</div>
    </div>
</div>

<div class="acct-block">
    <div class="acct-block-head">
        <div class="title"><span class="it">Recent</span> issues</div>
        <a href="<?= url('account/orders') ?>" class="acct-more">View all →</a>
    </div>
    <div class="acct-rows">
        <div class="acct-row acct-row--head">
            <span>Order</span><span>Dispatched</span><span>Pieces</span><span>Total</span><span>Status</span>
        </div>
        <?php foreach ($recentOrders as $o): ?>
            <div class="acct-row">
                <span class="acct-row-id"><?= e($o['id']) ?></span>
                <span><?= e($o['date']) ?></span>
                <span><?= (int)$o['items'] ?> pieces</span>
                <span><span class="currency">USD</span><?= (int)$o['total'] ?></span>
                <span><span class="acct-badge acct-badge--<?= strtolower($o['status']) ?>"><?= e($o['status']) ?></span></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="acct-block">
    <div class="acct-block-head">
        <div class="title"><span class="it">Profile</span></div>
        <a href="#" class="acct-more">Edit →</a>
    </div>
    <div class="acct-kv">
        <div class="acct-kv-row"><span class="label">Name</span><span class="val"><span class="it">Oona Vasquez</span></span></div>
        <div class="acct-kv-row"><span class="label">Email</span><span class="val">hello@example.com</span></div>
        <div class="acct-kv-row"><span class="label">Phone</span><span class="val">+44 20 7183 4122</span></div>
        <div class="acct-kv-row"><span class="label">Letters since</span><span class="val">January MMXXV</span></div>
    </div>
</div>
<?php
$accountContent = ob_get_clean();
$accountPage = 'dashboard';
require __DIR__ . '/../../partials/account-layout.php';
