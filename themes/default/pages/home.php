<?php
// Home page — Maison Èden. Pure PHP render, JS enhances. Data would normally come
// from controllers; placeholder arrays match the template's sample catalogue.

$img = fn(string $file) => theme_asset('images/' . $file);

$newly = [
    ['name' => 'Sorrento',      'cat' => 'Throws &amp; Textiles · Puglia, IT', 'price' => 184, 'img' => '82e151b5.jpg', 'alt' => '16d08610.jpg', 'tag' => 'New',         'tag_accent' => true ],
    ['name' => 'Vessel №04',    'cat' => 'Ceramics · Oaxaca, MX',              'price' => 96,  'img' => '4ed91b0c.jpg', 'alt' => '9a8849d6.jpg', 'tag' => 'Edition of 40','tag_accent' => false],
    ['name' => 'Reading Stool', 'cat' => 'Furniture · Suffolk, UK',            'price' => 420, 'img' => 'd6509e29.jpg', 'alt' => '6d6783d5.jpg', 'tag' => null,          'tag_accent' => false],
    ['name' => 'Bergamot &amp; Fig','cat'=>'Apothecary · Cornwall, UK',         'price' => 48,  'img' => '06ab06bd.jpg', 'alt' => '06ab06bd.jpg', 'tag' => 'Bestseller',  'tag_accent' => true ],
];

$archive = [
    ['name' => 'Etna Carafe',   'cat' => 'Tableware · Murano, IT',             'price' => 128, 'img' => '2dbb9403.jpg', 'alt' => 'b9ee2fe2.jpg', 'tag' => null,      'tag_accent' => false],
    ['name' => 'Atelier',       'cat' => 'Workwear · Okayama, JP',             'price' => 78,  'img' => '8458bccf.jpg', 'alt' => 'c7467e05.jpg', 'tag' => null,      'tag_accent' => false],
    ['name' => 'Letter Opener', 'cat' => 'Desk · Kyoto, JP',                   'price' => 64,  'img' => '1aff96ac.jpg', 'alt' => '9f747555.jpg', 'tag' => null,      'tag_accent' => false],
    ['name' => 'Rye',           'cat' => 'Throws &amp; Textiles · W. Yorkshire, UK','price'=>245,'img'=> 'ff63ec8b.jpg', 'alt' => 'd2991fbb.jpg', 'tag' => 'Limited','tag_accent' => false],
];

$bento = [
    ['name' => 'Textiles',  'cnt' => 14, 'img' => '82e151b5.jpg', 'mod' => 'tall'],
    ['name' => 'Ceramics',  'cnt' => 22, 'img' => '4ed91b0c.jpg', 'mod' => ''],
    ['name' => 'Table',     'cnt' => 18, 'img' => '6d6783d5.jpg', 'mod' => ''],
    ['name' => 'Apothecary','cnt' => 9,  'img' => 'b9ee2fe2.jpg', 'mod' => ''],
    ['name' => 'Furniture', 'cnt' => 21, 'img' => 'ff63ec8b.jpg', 'mod' => 'wide'],
];
?>
<div data-screen-label="01 Home">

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
            <p class="hero-lede">A rotating index of fifty-or-so pieces — ceramics, textiles, tools — sourced from workshops we have visited, cooked with, or sat quietly in.</p>
        </div>
        <div class="hero-meta">
            <div class="col"><div class="label">Currently</div><div class="val">84 objects</div></div>
            <div class="col"><div class="label">Workshops</div><div class="val">19 countries</div></div>
            <div class="col"><div class="label">Next release</div><div class="val">12 May</div></div>
            <div style="flex:1 1 0%;"></div>
            <button class="cart-btn" onclick="location.href='<?= url('products') ?>'">Enter the index
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
            </button>
        </div>
    </div>
    <div class="hero-right">
        <div class="hero-img" style="background-image: url('<?= $img('d6509e29.jpg') ?>');"></div>
        <div class="hero-side-label">Maison Èden · Issue Nº 07</div>
        <div class="hero-floating-card">
            <div class="swatch"></div>
            <div class="info">
                <div class="name">Linen Sorrento</div>
                <div class="desc">Puglia · 100% flax · 184 USD</div>
            </div>
            <div class="arrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 17 17 7"></path><path d="M8 7h9v9"></path></svg>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div class="num">§ 02 — Currently</div>
        <div class="title">Newly <span class="it">catalogued</span></div>
        <div class="meta">Updated 17.IV.MMXXVI</div>
    </div>
    <div class="grid-4">
        <?php foreach ($newly as $p): ?>
            <article class="card">
                <div class="card-img">
                    <div class="img-layer" style="background-image: url('<?= $img($p['img']) ?>');"></div>
                    <div class="img-layer alt" style="background-image: url('<?= $img($p['alt']) ?>');"></div>
                    <?php if ($p['tag']): ?>
                        <span class="card-tag<?= $p['tag_accent'] ? ' accent' : '' ?>"><?= $p['tag'] ?></span>
                    <?php endif; ?>
                    <button class="card-quick"><span>Add · USD <?= (int)$p['price'] ?></span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                    </button>
                </div>
                <div class="card-meta">
                    <div>
                        <div class="card-name"><span class="it"><?= $p['name'] ?></span></div>
                        <div class="card-cat"><?= $p['cat'] ?></div>
                    </div>
                    <div class="card-price"><span class="currency">USD</span><?= (int)$p['price'] ?></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="editorial">
    <div class="editorial-text">
        <div class="hero-eyebrow" style="margin-bottom:24px;">
            <span class="num">Journal</span>
            <span>Nº 14 · Spring</span>
        </div>
        <blockquote class="quote">"We do not sell objects so much as <span class="it">admit them</span>, one by one, into a slowly growing room."</blockquote>
        <div class="by">— Oona Vasquez, Founder</div>
    </div>
    <div class="editorial-img" style="background-image: url('<?= $img('d6509e29.jpg') ?>');"></div>
</section>

<section class="section">
    <div class="section-head">
        <div class="num">§ 03 — Rooms</div>
        <div class="title">The <span class="it">departments</span></div>
        <div class="meta">Seven · all seasons</div>
    </div>
    <div class="bento">
        <?php foreach ($bento as $b): ?>
            <div class="bento-cell <?= e($b['mod']) ?>">
                <div class="bento-img" style="background-image: url('<?= $img($b['img']) ?>');"></div>
                <div class="bento-label">
                    <div class="name"><span class="it"><?= e($b['name']) ?></span></div>
                    <div class="cnt"><?= (int)$b['cnt'] ?> objects →</div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="section-head">
        <div class="num">§ 04 — Archive</div>
        <div class="title">From the <span class="it">slower shelf</span></div>
        <div class="meta">Editions of ≤ 40</div>
    </div>
    <div class="grid-4">
        <?php foreach ($archive as $p): ?>
            <article class="card">
                <div class="card-img">
                    <div class="img-layer" style="background-image: url('<?= $img($p['img']) ?>');"></div>
                    <div class="img-layer alt" style="background-image: url('<?= $img($p['alt']) ?>');"></div>
                    <?php if ($p['tag']): ?>
                        <span class="card-tag<?= $p['tag_accent'] ? ' accent' : '' ?>"><?= $p['tag'] ?></span>
                    <?php endif; ?>
                    <button class="card-quick"><span>Add · USD <?= (int)$p['price'] ?></span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                    </button>
                </div>
                <div class="card-meta">
                    <div>
                        <div class="card-name"><span class="it"><?= $p['name'] ?></span></div>
                        <div class="card-cat"><?= $p['cat'] ?></div>
                    </div>
                    <div class="card-price"><span class="currency">USD</span><?= (int)$p['price'] ?></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="subscribe">
    <div class="eyebrow">✦ The Correspondence</div>
    <h2>A <span class="it">quiet letter,</span><br>twice a season.</h2>
    <p class="t-body" style="max-width:560px;margin:24px auto 0;">New arrivals, workshop notes, and the occasional recipe. No more than six times a year.</p>
    <form class="sub-form" method="POST" action="<?= url('newsletter/subscribe') ?>">
        <input name="email" type="email" placeholder="your.address@domain" value="" required>
        <button type="submit">Subscribe →</button>
    </form>
</section>

</div>
