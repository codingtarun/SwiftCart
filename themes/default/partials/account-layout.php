<?php
$nav = [
    'dashboard' => ['label' => 'Overview',  'href' => 'account'],
    'orders'    => ['label' => 'Orders',    'href' => 'account/orders'],
    'wishlist'  => ['label' => 'Wishlist',  'href' => 'account/wishlist'],
    'addresses' => ['label' => 'Addresses', 'href' => 'account/addresses'],
    'returns'   => ['label' => 'Returns',   'href' => 'account/returns'],
];
$name  = $_SESSION['user_name']  ?? 'Oona V.';
$email = $_SESSION['user_email'] ?? 'hello@example.com';
?>
<section class="acct">
    <aside class="acct-side">
        <div class="acct-eyebrow">
            <span class="num">The desk</span>
            <span>Signed in</span>
        </div>

        <div class="acct-user">
            <div class="acct-avatar"><?= e(strtoupper(substr($name, 0, 1))) ?></div>
            <div class="acct-user-meta">
                <div class="acct-user-name"><span class="it"><?= e($name) ?></span></div>
                <div class="acct-user-email"><?= e($email) ?></div>
            </div>
        </div>

        <nav class="acct-nav">
            <?php foreach ($nav as $key => $item): ?>
                <a href="<?= url($item['href']) ?>"
                   class="acct-nav-link <?= ($accountPage ?? '') === $key ? 'is-active' : '' ?>">
                    <span class="n">0<?= array_search($key, array_keys($nav)) + 1 ?></span>
                    <span class="l"><?= e($item['label']) ?></span>
                    <span class="arrow">→</span>
                </a>
            <?php endforeach; ?>
        </nav>

        <a href="<?= url('logout') ?>" class="acct-logout">Sign out →</a>
    </aside>

    <div class="acct-main">
        <?= $accountContent ?>
    </div>
</section>
