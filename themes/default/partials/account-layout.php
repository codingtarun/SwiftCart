<?php
// $accountPage  — active section key e.g. 'orders'
// $accountTitle — page heading
// $accountContent — rendered inner content
$nav = [
    'dashboard'  => ['label'=>'Overview',   'icon'=>'<rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><rect x="9" y="9" width="6" height="6" rx="1"/>'],
    'orders'     => ['label'=>'My Orders',  'icon'=>'<path d="M4 3h8l3 4v10H1V7z"/><path d="M4 7h8"/>'],
    'wishlist'   => ['label'=>'Wishlist',   'icon'=>'<path d="M8 14s-6-3.5-6-7.5a3.5 3.5 0 016-2.45A3.5 3.5 0 0114 6.5c0 4-6 7.5-6 7.5z"/>'],
    'addresses'  => ['label'=>'Addresses',  'icon'=>'<path d="M8 2a5 5 0 00-5 5c0 4 5 9 5 9s5-5 5-9a5 5 0 00-5-5z"/><circle cx="8" cy="7" r="1.5"/>'],
    'returns'    => ['label'=>'Returns',    'icon'=>'<path d="M2 8h10M6 4l-4 4 4 4"/><path d="M7 4h5a4 4 0 010 8h-2"/>'],
];
?>
<div class="breadcrumb-bar">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= url() ?>">Home</a><span>/</span>
            <span>My Account</span>
        </nav>
    </div>
</div>

<div class="container account-layout">

    <!-- Sidebar nav -->
    <aside class="account-sidebar">
        <div class="account-sidebar__user">
            <div class="account-sidebar__avatar">TC</div>
            <div>
                <div class="account-sidebar__name">Tarun Chauhan</div>
                <div class="account-sidebar__email">hello@example.com</div>
            </div>
        </div>

        <nav class="account-nav">
            <?php foreach ($nav as $key => $item): ?>
            <a href="<?= url($key === 'dashboard' ? 'account' : 'account/' . $key) ?>"
               class="account-nav__link <?= ($accountPage === $key) ? 'is-active' : '' ?>">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <?= $item['icon'] ?>
                </svg>
                <?= e($item['label']) ?>
            </a>
            <?php endforeach ?>
        </nav>

        <a href="<?= url('logout') ?>" class="account-nav__logout">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M6 2H2v12h4M10 5l4 3-4 3M7 8h7"/>
            </svg>
            Sign Out
        </a>
    </aside>

    <!-- Main content -->
    <div class="account-main">
        <?= $accountContent ?>
    </div>

</div>
