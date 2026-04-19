<?php
/**
 * Home page — Maison Eden layout
 * Placeholder data; replace with DB calls once models are wired.
 */

$featured = [
    ['id'=>1,'name'=>'Linen Throw No. 04',      'slug'=>'linen-throw-04',      'price'=>12900,'original_price'=>null, 'badge'=>'New',     'image'=>null,'image_hover'=>null],
    ['id'=>2,'name'=>'Brass Candlestick Pair',   'slug'=>'brass-candlestick',   'price'=>8400, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
    ['id'=>3,'name'=>'Handthrown Bowl, Smoke',   'slug'=>'bowl-smoke',          'price'=>6200, 'original_price'=>7800, 'badge'=>'Edition', 'image'=>null,'image_hover'=>null],
    ['id'=>4,'name'=>'Oak Tray, Large',           'slug'=>'oak-tray-large',      'price'=>9500, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
];

$archive = [
    ['id'=>5,'name'=>'Linen Cushion, Bone',      'slug'=>'cushion-bone',        'price'=>5400, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
    ['id'=>6,'name'=>'Marble Coaster Set',        'slug'=>'marble-coasters',     'price'=>4800, 'original_price'=>6000, 'badge'=>'Sale',    'image'=>null,'image_hover'=>null],
    ['id'=>7,'name'=>'Wax Taper Bundle',          'slug'=>'wax-tapers',          'price'=>2200, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
    ['id'=>8,'name'=>'Glass Bud Vase',            'slug'=>'glass-bud-vase',      'price'=>3600, 'original_price'=>null, 'badge'=>'New',     'image'=>null,'image_hover'=>null],
];
?>

<!-- ── §01 HERO ──────────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero-text">
        <p class="over">New season</p>
        <h1>Objects for<br><em>unhurried</em><br>rooms.</h1>
        <p class="sub">A small, considered catalogue — made to last, chosen with care.</p>
        <a href="<?= url('products') ?>" class="hero-cta">Explore the catalogue →</a>
    </div>
    <div class="hero-img">
        <div class="hero-placeholder" aria-hidden="true"></div>
    </div>
</section>

<!-- ── §02 FEATURED GRID ─────────────────────────────────────────── -->
<section class="section-gap">
    <div class="section-head">
        <div class="section-label">Featured</div>
        <h2 class="section-title">New &amp; Notable</h2>
        <a href="<?= url('products?tag=new') ?>" class="section-more">View all</a>
    </div>

    <div class="grid-4">
        <?php foreach ($featured as $p): ?>
        <?php require __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
</section>

<!-- ── §03 EDITORIAL ─────────────────────────────────────────────── -->
<section class="editorial">
    <div class="ed-img">
        <div class="ed-placeholder" aria-hidden="true"></div>
    </div>
    <div class="ed-body">
        <p class="over">On craft</p>
        <h2>Made without<br>shortcuts.</h2>
        <p>Every object in the catalogue passes through the same question: would we keep it ourselves? Most things don't make it. The ones that do are here.</p>
        <a href="<?= url('about') ?>">Our story →</a>
    </div>
</section>

<!-- ── §04 BENTO ──────────────────────────────────────────────────── -->
<section class="bento section-gap">
    <div class="bento-large">
        <div class="bento-placeholder" aria-hidden="true"></div>
        <div class="bento-caption">
            <p class="over">This season</p>
            <h3>The Quiet Collection</h3>
        </div>
        <a href="<?= url('products?tag=edition') ?>" class="bento-cta" aria-label="Shop The Quiet Collection">Shop now →</a>
    </div>
    <div class="bento-stack">
        <div class="bento-small">
            <div class="bento-placeholder" aria-hidden="true"></div>
            <div class="bento-caption">
                <h4>For the table</h4>
                <a href="<?= url('products?tag=table') ?>">Explore →</a>
            </div>
        </div>
        <div class="bento-small">
            <div class="bento-placeholder" aria-hidden="true"></div>
            <div class="bento-caption">
                <h4>For the shelf</h4>
                <a href="<?= url('products?tag=shelf') ?>">Explore →</a>
            </div>
        </div>
    </div>
</section>

<!-- ── §05 ARCHIVE GRID ───────────────────────────────────────────── -->
<section class="section-gap">
    <div class="section-head">
        <div class="section-label">Archive</div>
        <h2 class="section-title">From the Vault</h2>
        <a href="<?= url('products') ?>" class="section-more">See all objects</a>
    </div>

    <div class="grid-4">
        <?php foreach ($archive as $p): ?>
        <?php require __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
</section>

<!-- ── §06 SUBSCRIBE ─────────────────────────────────────────────── -->
<section class="subscribe">
    <p class="over">The list</p>
    <h2>Slow letters, not fast news.</h2>
    <p class="sub">New arrivals, occasional notes on craft. Once a month at most. No noise.</p>
    <form class="subscribe-form" action="<?= url('api/newsletter/subscribe') ?>" method="POST"
          data-subscribe-form>
        <input type="hidden" name="_csrf" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
        <input type="email" name="email" placeholder="your@email.com"
               autocomplete="email" required aria-label="Email address">
        <button type="submit">Subscribe</button>
    </form>
</section>
