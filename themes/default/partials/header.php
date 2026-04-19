<?php
$storeName   = e(\Core\Config::get('store.name', 'SwiftCart'));
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
?>

<!-- Announce bar — CSS marquee, pause-on-hover via CSS -->
<div class="announce">
    <div class="announce-track">
        <span>Complimentary shipping on orders over <?= e(\Core\Config::get('store.currency', 'USD')) ?> 200</span>
        <span class="dot-sm">✦</span>
        <span>New arrivals this season</span>
        <span class="dot-sm">✦</span>
        <span>Hand-wrapped with care</span>
        <span class="dot-sm">✦</span>
        <span>Complimentary shipping on orders over <?= e(\Core\Config::get('store.currency', 'USD')) ?> 200</span>
        <span class="dot-sm">✦</span>
        <span>New arrivals this season</span>
        <span class="dot-sm">✦</span>
        <span>Hand-wrapped with care</span>
        <span class="dot-sm">✦</span>
    </div>
</div>

<!-- Top bar -->
<header class="topbar">

    <nav class="nav-left" aria-label="Primary navigation">
        <a href="<?= url('products') ?>"
           class="nav-link<?= strpos($currentPath, '/products') === 0 ? ' is-active' : '' ?>">Objects</a>
        <a href="<?= url('products?tag=new') ?>" class="nav-link">New</a>
        <a href="<?= url('categories') ?>"
           class="nav-link<?= strpos($currentPath, '/categories') === 0 ? ' is-active' : '' ?>">Rooms</a>
        <a href="<?= url('products?tag=edition') ?>" class="nav-link">Editions</a>
    </nav>

    <a href="<?= url() ?>" class="brand" aria-label="<?= $storeName ?> — home">
        <div><?= $storeName ?></div>
        <div class="brand-sub">Est. MMXXV · SwiftCart</div>
    </a>

    <nav class="nav-right" aria-label="Secondary navigation">
        <a href="<?= url('about') ?>"
           class="nav-link<?= strpos($currentPath, '/about') === 0 ? ' is-active' : '' ?>">Atelier</a>
        <a href="<?= url('contact') ?>"
           class="nav-link<?= strpos($currentPath, '/contact') === 0 ? ' is-active' : '' ?>">Contact</a>

        <a href="<?= url('account') ?>" class="icon-btn" aria-label="Account">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="12" cy="9" r="4"/>
                <path d="M4 20c1.5-4 5-6 8-6s6.5 2 8 6"/>
            </svg>
        </a>

        <button class="cart-btn" data-open-cart aria-label="Open cart">
            <span class="dot"></span>Cart
            <span>·</span>
            <span data-cart-count>00</span>
        </button>
    </nav>

</header>
