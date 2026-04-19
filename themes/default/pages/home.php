<?php
/**
 * Home page — Maison Eden
 * Placeholder data; replace with DB queries once models are wired.
 */

$featured = [
    ['id'=>1,'name'=>'Linen Sorrento',      'italic'=>'Sorrento',      'slug'=>'linen-sorrento',    'price'=>184,'currency'=>'USD','tag'=>'New',        'category'=>'Throws & Textiles','origin'=>'Puglia, IT',    'image'=>null,'image_hover'=>null],
    ['id'=>2,'name'=>'Terra Vessel №04',    'italic'=>'Vessel №04',    'slug'=>'terra-vessel-04',   'price'=>96, 'currency'=>'USD','tag'=>'Edition of 40','category'=>'Ceramics',        'origin'=>'Oaxaca, MX',   'image'=>null,'image_hover'=>null],
    ['id'=>3,'name'=>'Oak Reading Stool',   'italic'=>'Reading Stool', 'slug'=>'oak-reading-stool', 'price'=>420,'currency'=>'USD','tag'=>null,          'category'=>'Furniture',        'origin'=>'Suffolk, UK',  'image'=>null,'image_hover'=>null],
    ['id'=>4,'name'=>'Bergamot & Fig',      'italic'=>'Bergamot & Fig','slug'=>'bergamot-fig',      'price'=>48, 'currency'=>'USD','tag'=>'Bestseller',  'category'=>'Apothecary',       'origin'=>'Cornwall, UK', 'image'=>null,'image_hover'=>null],
];

$archive = [
    ['id'=>5,'name'=>'Etna Glass Carafe',   'italic'=>'Etna Carafe',   'slug'=>'etna-carafe',       'price'=>128,'currency'=>'USD','tag'=>null,          'category'=>'Tableware',        'origin'=>'Murano, IT',   'image'=>null,'image_hover'=>null],
    ['id'=>6,'name'=>'Atelier Apron',       'italic'=>'Atelier',       'slug'=>'atelier-apron',     'price'=>78, 'currency'=>'USD','tag'=>null,          'category'=>'Workwear',         'origin'=>'Okayama, JP',  'image'=>null,'image_hover'=>null],
    ['id'=>7,'name'=>'Bronze Letter Opener','italic'=>'Letter Opener', 'slug'=>'bronze-letter-opener','price'=>64,'currency'=>'USD','tag'=>null,         'category'=>'Desk',             'origin'=>'Kyoto, JP',    'image'=>null,'image_hover'=>null],
    ['id'=>8,'name'=>'Rye Wool Blanket',    'italic'=>'Rye',           'slug'=>'rye-wool-blanket',  'price'=>245,'currency'=>'USD','tag'=>'Limited',     'category'=>'Throws & Textiles','origin'=>'W. Yorkshire, UK','image'=>null,'image_hover'=>null],
];

$bentoCells = [
    ['cls'=>'tall', 'it'=>'Textiles',   'cnt'=>'14 objects', 'href'=>url('products?cat=Throws+%26+Textiles')],
    ['cls'=>'',     'it'=>'Ceramics',   'cnt'=>'22 objects', 'href'=>url('products?cat=Ceramics')],
    ['cls'=>'',     'it'=>'Tableware',  'cnt'=>'18 objects', 'href'=>url('products?cat=Tableware')],
    ['cls'=>'',     'it'=>'Apothecary','cnt'=>'9 objects',  'href'=>url('products?cat=Apothecary')],
    ['cls'=>'wide', 'it'=>'Furniture',  'cnt'=>'21 objects', 'href'=>url('products?cat=Furniture')],
];
?>

<!-- ── HERO ──────────────────────────────────────────────────── -->
<section class="hero">

    <div class="hero-left">
        <div>
            <div class="hero-eyebrow">
                <span class="num">Issue № 07</span>
                <span>Spring / Summer — MMXXVI</span>
            </div>
            <h1 class="hero-title">
                <span class="rule-inline"></span>Objects,<br>
                softly <span class="accent it">considered.</span><br>
                <span class="it">A quiet</span> catalogue.
            </h1>
            <p class="hero-lede">
                A rotating index of fifty-or-so pieces — ceramics, textiles, tools —
                sourced from workshops we have visited, cooked with, or sat quietly in.
            </p>
        </div>
        <div class="hero-meta">
            <div class="col">
                <div class="label">Currently</div>
                <div class="val">84 objects</div>
            </div>
            <div class="col">
                <div class="label">Workshops</div>
                <div class="val">19 countries</div>
            </div>
            <div class="col">
                <div class="label">Next release</div>
                <div class="val">12 May</div>
            </div>
            <div style="flex:1"></div>
            <a href="<?= url('products') ?>" class="cart-btn">
                Enter the index
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="16" height="16"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
            </a>
        </div>
    </div>

    <div class="hero-right">
        <div class="hero-img"></div>
        <div class="hero-side-label"><?= e(\Core\Config::get('store.name', 'SwiftCart')) ?> · Issue Nº 07</div>
        <a href="<?= url('products') ?>" class="hero-floating-card">
            <div class="swatch"></div>
            <div class="info">
                <div class="name">Linen Sorrento</div>
                <div class="desc">Puglia · 100% flax · 184 USD</div>
            </div>
            <div class="arrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="14" height="14"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
            </div>
        </a>
    </div>

</section>

<!-- ── §02 FEATURED GRID ─────────────────────────────────────── -->
<section class="section">
    <div class="section-head">
        <div class="num">§ 02 — Currently</div>
        <div class="title">Newly <span class="it">catalogued</span></div>
        <div class="meta">Updated <?= date('d.m.Y') ?></div>
    </div>
    <div class="grid-4">
        <?php foreach ($featured as $p): ?>
        <?php require __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
</section>

<!-- ── EDITORIAL ─────────────────────────────────────────────── -->
<section class="editorial">
    <div class="editorial-text">
        <div class="hero-eyebrow" style="margin-bottom:24px">
            <span class="num">Journal</span>
            <span>Nº 14 · Spring</span>
        </div>
        <blockquote class="quote">
            "We do not sell objects so much as <span class="it">admit them</span>,
            one by one, into a slowly growing room."
        </blockquote>
        <div class="by">— Oona Vasquez, Founder</div>
    </div>
    <div class="editorial-img"></div>
</section>

<!-- ── §03 DEPARTMENTS / BENTO ───────────────────────────────── -->
<section class="section">
    <div class="section-head">
        <div class="num">§ 03 — Rooms</div>
        <div class="title">The <span class="it">departments</span></div>
        <div class="meta">Seven · all seasons</div>
    </div>
    <div class="bento">
        <?php foreach ($bentoCells as $cell): ?>
        <a href="<?= $cell['href'] ?>" class="bento-cell <?= e($cell['cls']) ?>">
            <div class="bento-img"></div>
            <div class="bento-label">
                <div class="name"><span class="it"><?= e($cell['it']) ?></span></div>
                <div class="cnt"><?= e($cell['cnt']) ?> →</div>
            </div>
        </a>
        <?php endforeach ?>
    </div>
</section>

<!-- ── §04 ARCHIVE GRID ──────────────────────────────────────── -->
<section class="section" style="padding-top:0">
    <div class="section-head">
        <div class="num">§ 04 — Archive</div>
        <div class="title">From the <span class="it">slower shelf</span></div>
        <div class="meta">Editions of ≤ 40</div>
    </div>
    <div class="grid-4">
        <?php foreach ($archive as $p): ?>
        <?php require __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
</section>

<!-- ── SUBSCRIBE ─────────────────────────────────────────────── -->
<section class="subscribe">
    <div class="eyebrow">✦ The Correspondence</div>
    <h2>A <span class="it">quiet letter,</span><br>twice a season.</h2>
    <p class="t-body" style="max-width:560px;margin:24px auto 0">
        New arrivals, workshop notes, and the occasional recipe. No more than six times a year.
    </p>
    <form class="sub-form" action="<?= url('api/newsletter/subscribe') ?>" method="POST" data-subscribe-form>
        <input type="hidden" name="_csrf" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
        <input type="email" name="email" placeholder="your.address@domain" autocomplete="email" required>
        <button type="submit">Subscribe →</button>
    </form>
</section>
