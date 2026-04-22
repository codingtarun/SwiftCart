<?php
$announce = [
    'Complimentary shipping on orders over 200 USD',
    'Issue Nº 14 of the Journal — out now',
    'New arrivals from Oaxaca',
    'Atelier visits by appointment · Marylebone, London',
    'Hand-wrapped with linen twine',
];
?>
<div class="announce">
    <div class="announce-track">
        <?php for ($i = 0; $i < 2; $i++): foreach ($announce as $msg): ?>
            <span><?= e($msg) ?></span><span class="dot-sm">✦</span>
        <?php endforeach; endfor; ?>
    </div>
</div>

<header class="topbar">
    <nav class="nav-left">
        <a href="<?= url('/') ?>" class="nav-link is-active">Index</a>
        <a href="<?= url('products') ?>" class="nav-link">Objects</a>
        <a href="<?= url('products?sort=new') ?>" class="nav-link">New</a>
        <a href="<?= url('products?tag=editions') ?>" class="nav-link">Editions</a>
    </nav>

    <a href="<?= url('/') ?>" class="brand">
        <div>Maison <span class="amp">È</span>den</div>
        <div class="brand-sub">Est. MMXVIII · London</div>
    </a>

    <nav class="nav-right">
        <a href="<?= url('journal') ?>" class="nav-link">Journal</a>
        <a href="<?= url('about') ?>" class="nav-link">Atelier</a>
        <button class="icon-btn" aria-label="Search" data-open-search>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
        </button>
        <button class="icon-btn" aria-label="Account" onclick="location.href='<?= url('account') ?>'">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="9" r="4"></circle><path d="M4 20c1.5-4 5-6 8-6s6.5 2 8 6"></path></svg>
        </button>
        <button class="cart-btn" data-open-drawer>
            <span class="dot"></span>Cart <span>·</span> <span data-cart-count>00</span>
        </button>
    </nav>
</header>
