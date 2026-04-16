<?php
// Placeholder data — will be replaced with real DB queries in Session 7

// Chart data
$revenueLabels = ['10 Apr','11 Apr','12 Apr','13 Apr','14 Apr','15 Apr','16 Apr'];
$revenueValues = [14200, 18900, 15600, 22100, 19400, 27800, 24300];

$ordersLabels = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
$ordersValues = [32, 41, 28, 55, 47, 63, 52];

$statusLabels = ['Paid','Pending','Shipped','Refunded'];
$statusValues = [210,  68,       54,       16];

$stats = [
    ['label' => 'Total Revenue',  'value' => '₹1,24,580', 'change' => '+12.4% this month',  'trend' => 'up'],
    ['label' => 'Orders',         'value' => '348',        'change' => '+8 today',            'trend' => 'up'],
    ['label' => 'Products',       'value' => '124',        'change' => '3 low stock',         'trend' => 'down'],
    ['label' => 'Customers',      'value' => '1,092',      'change' => '+24 this week',       'trend' => 'up'],
];

$orders = [
    ['id' => '#1048', 'customer' => 'Rahul Sharma',  'date' => 'Today, 11:42 AM', 'amount' => '₹2,499', 'status' => 'paid'],
    ['id' => '#1047', 'customer' => 'Priya Mehta',   'date' => 'Today, 10:15 AM', 'amount' => '₹899',   'status' => 'pending'],
    ['id' => '#1046', 'customer' => 'Amit Verma',    'date' => 'Yesterday',       'amount' => '₹5,200', 'status' => 'paid'],
    ['id' => '#1045', 'customer' => 'Sneha Kapoor',  'date' => 'Yesterday',       'amount' => '₹1,150', 'status' => 'shipped'],
    ['id' => '#1044', 'customer' => 'Vikram Singh',  'date' => '14 Apr',          'amount' => '₹3,750', 'status' => 'refunded'],
];

$statusMap = [
    'paid'      => ['label' => 'Paid',      'class' => 'sc-badge--green'],
    'pending'   => ['label' => 'Pending',   'class' => 'sc-badge--amber'],
    'shipped'   => ['label' => 'Shipped',   'class' => 'sc-badge--gray'],
    'refunded'  => ['label' => 'Refunded',  'class' => 'sc-badge--red'],
    'cancelled' => ['label' => 'Cancelled', 'class' => 'sc-badge--red'],
];
?>

<!-- Stat Cards -->
<div class="sc-stats">
    <?php foreach ($stats as $i => $stat): ?>
    <div class="sc-stat">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div class="sc-stat__label"><?= e($stat['label']) ?></div>
            <?php if ($i === 0): ?>
            <div data-chart="sparkline"
                 data-values='<?= json_encode($revenueValues) ?>'
                 data-color="<?= $stat['trend'] === 'up' ? 'var(--status-green)' : 'var(--status-red)' ?>">
            </div>
            <?php elseif ($i === 1): ?>
            <div data-chart="sparkline"
                 data-values='<?= json_encode($ordersValues) ?>'
                 data-color="var(--status-green)">
            </div>
            <?php endif ?>
        </div>
        <div class="sc-stat__value"><?= e($stat['value']) ?></div>
        <div class="sc-stat__change sc-stat__change--<?= e($stat['trend']) ?>">
            <?= e($stat['change']) ?>
        </div>
    </div>
    <?php endforeach ?>
</div>

<!-- Charts Row -->
<div class="sc-charts-row">

    <!-- Revenue line chart -->
    <div class="sc-chart-card">
        <div class="sc-chart-card__header">
            <span class="sc-chart-card__title">Revenue (last 7 days)</span>
            <span class="sc-chart-card__meta">₹1,42,300 total</span>
        </div>
        <div class="sc-chart-card__body">
            <div data-chart="line"
                 data-labels='<?= json_encode($revenueLabels) ?>'
                 data-values='<?= json_encode($revenueValues) ?>'
                 data-prefix="₹">
            </div>
        </div>
    </div>

    <!-- Order status donut -->
    <div class="sc-chart-card">
        <div class="sc-chart-card__header">
            <span class="sc-chart-card__title">Order Status</span>
            <span class="sc-chart-card__meta">348 orders</span>
        </div>
        <div class="sc-chart-card__body">
            <div class="sc-chart--donut">
                <div data-chart="donut"
                     data-labels='<?= json_encode($statusLabels) ?>'
                     data-values='<?= json_encode($statusValues) ?>'>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Orders bar chart -->
<div class="sc-chart-card">
    <div class="sc-chart-card__header">
        <span class="sc-chart-card__title">Orders this week</span>
        <span class="sc-chart-card__meta">318 total</span>
    </div>
    <div class="sc-chart-card__body">
        <div data-chart="bar"
             data-labels='<?= json_encode($ordersLabels) ?>'
             data-values='<?= json_encode($ordersValues) ?>'>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="sc-section-header">
    <h2>Recent Orders</h2>
    <a href="/admin?page=orders" class="sc-btn sc-btn--secondary sc-btn--sm">View all</a>
</div>

<div class="sc-table-wrap">
    <table class="sc-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <?php $badge = $statusMap[$order['status']] ?? $statusMap['pending']; ?>
            <tr>
                <td class="sc-table__id"><?= e($order['id']) ?></td>
                <td><?= e($order['customer']) ?></td>
                <td class="sc-text-secondary"><?= e($order['date']) ?></td>
                <td class="sc-table__amount"><?= e($order['amount']) ?></td>
                <td>
                    <span class="sc-badge <?= $badge['class'] ?>">
                        <?= $badge['label'] ?>
                    </span>
                </td>
                <td>
                    <a href="#" class="sc-btn sc-btn--ghost sc-btn--sm">View</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
