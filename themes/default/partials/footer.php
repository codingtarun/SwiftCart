<?php
$storeName = e(\Core\Config::get('store.name', 'SwiftCart'));
$year      = date('Y');
?>

<!-- ── FOOTER ──────────────────────────────────────────────── -->
<footer>

    <div class="f-brand">
        <div class="brand-big"><?= $storeName ?></div>
        <div class="tag">A small, considered catalogue of objects for unhurried rooms.</div>
    </div>

    <div class="f-col">
        <h4>Catalogue</h4>
        <ul>
            <li><a href="<?= url('products') ?>">All objects</a></li>
            <li><a href="<?= url('products?tag=new') ?>">New arrivals</a></li>
            <li><a href="<?= url('products?tag=edition') ?>">Editions</a></li>
            <li><a href="<?= url('categories') ?>">Rooms</a></li>
        </ul>
    </div>

    <div class="f-col">
        <h4>Atelier</h4>
        <ul>
            <li><a href="<?= url('about') ?>">Our story</a></li>
            <li><a href="<?= url('contact') ?>">Contact</a></li>
            <li><a href="<?= url('faq') ?>">FAQ</a></li>
        </ul>
    </div>

    <div class="f-col">
        <h4>Practical</h4>
        <ul>
            <li><a href="<?= url('shipping') ?>">Shipping</a></li>
            <li><a href="<?= url('returns') ?>">Returns</a></li>
            <li><a href="<?= url('privacy') ?>">Privacy</a></li>
            <li><a href="<?= url('terms') ?>">Terms</a></li>
        </ul>
    </div>

    <div class="f-bottom">
        <span>&copy; <?= $year ?> <?= $storeName ?></span>
        <span>Built on SwiftCart</span>
    </div>

</footer>

<!-- ── CART DRAWER ─────────────────────────────────────────── -->
<div class="drawer-shade" id="sc-cart-shade" data-close-drawer></div>

<aside class="drawer" id="sc-cart-drawer" aria-hidden="true" aria-label="Your basket">

    <div class="drawer-head">
        <div class="title">Your <span class="it">basket</span></div>
        <button class="close" data-close-drawer aria-label="Close cart">Close ×</button>
    </div>

    <div class="drawer-body" data-cart-items>
        <div class="drawer-empty">
            <div class="lg">empty, for now.</div>
            <div class="sm">No objects selected</div>
        </div>
    </div>

    <div class="drawer-foot" id="sc-cart-foot" style="display:none">
        <div class="row"><span class="l">Subtotal</span><span class="r" data-cart-subtotal>—</span></div>
        <div class="row"><span class="l">Shipping</span><span class="r">Calculated at checkout</span></div>
        <div class="row total"><span class="l">Total</span><span class="r" data-cart-total>—</span></div>
        <a href="<?= url('checkout') ?>" class="checkout">Proceed to Checkout →</a>
    </div>

</aside>
