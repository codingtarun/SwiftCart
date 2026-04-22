<footer>
    <div class="f-brand">
        <div class="brand-big">Maison <span class="amp">È</span>den</div>
        <div class="tag">A small, slow catalogue of objects for considered rooms. Est. MMXVIII.</div>
    </div>
    <div class="f-col">
        <h4>Catalogue</h4>
        <ul>
            <li><a href="<?= url('products') ?>">All objects</a></li>
            <li><a href="<?= url('products?sort=new') ?>">New arrivals</a></li>
            <li><a href="<?= url('products?tag=editions') ?>">Editions</a></li>
            <li><a href="<?= url('products?tag=archive') ?>">Archive</a></li>
        </ul>
    </div>
    <div class="f-col">
        <h4>Atelier</h4>
        <ul>
            <li><a href="<?= url('about') ?>">Our story</a></li>
            <li><a href="<?= url('workshops') ?>">Workshops</a></li>
            <li><a href="<?= url('journal') ?>">Journal</a></li>
            <li><a href="<?= url('contact') ?>">Appointments</a></li>
        </ul>
    </div>
    <div class="f-col">
        <h4>Practical</h4>
        <ul>
            <li><a href="<?= url('shipping') ?>">Shipping</a></li>
            <li><a href="<?= url('returns-policy') ?>">Returns</a></li>
            <li><a href="<?= url('care') ?>">Care</a></li>
            <li><a href="<?= url('contact') ?>">Contact</a></li>
        </ul>
    </div>
    <div class="f-bottom">
        <span>© MMXXVI Maison Èden Ltd · 12 Chiltern Street, London W1</span>
        <span>Built on SwiftCart · v0.4</span>
    </div>
</footer>

<div class="drawer-shade" data-close-drawer></div>
<aside class="drawer" aria-hidden="true">
    <div class="drawer-head">
        <div class="title">Your <span class="it">basket</span></div>
        <button class="close" data-close-drawer>Close ×</button>
    </div>
    <div class="drawer-body" data-cart-items>
        <div class="drawer-empty">
            <div class="lg">empty, for now.</div>
            <div class="sm">No objects selected</div>
        </div>
    </div>
</aside>
