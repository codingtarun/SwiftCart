<?php
$img = fn(string $f) => theme_asset('images/' . $f);

$methods = [
    ['name' => 'Standard',   'time' => '3–5 working days',          'cost' => 'Free on orders ≥ 200 USD · 12 USD below',   'where' => 'Worldwide'],
    ['name' => 'Express',    'time' => '1–2 working days',          'cost' => '24 USD flat',                               'where' => 'EU, UK, US'],
    ['name' => 'White-glove','time' => 'Scheduled · by request',    'cost' => 'Quoted per object',                         'where' => 'London · by hand'],
    ['name' => 'Collection', 'time' => 'Same day, by appointment',  'cost' => 'Complimentary',                             'where' => 'Chiltern Street, W1'],
];

$notes = [
    ['num' => '§ I',  'name' => 'Hand-wrapped', 'body' => 'Every object is wrapped in unbleached tissue, linen twine, and a small letter of provenance.'],
    ['num' => '§ II', 'name' => 'Dispatched',   'body' => 'Orders placed before 14:00 GMT ship the same working day. After that, the following morning.'],
    ['num' => '§ III','name' => 'Traced',       'body' => 'You receive a tracking note the moment your piece leaves the atelier — one link, no bloat.'],
    ['num' => '§ IV', 'name' => 'Damaged?',     'body' => 'Photograph the package before opening it, write within 48 hours, and we will replace or refund in full.'],
];
?>
<section class="hero">
    <div class="hero-left">
        <div>
            <div class="hero-eyebrow">
                <span class="num">Practical</span>
                <span>Shipping &amp; delivery</span>
            </div>
            <h1 class="hero-title">
                <span class="rule-inline"></span>Wrapped,<br>
                <span class="it">sent slowly,</span><br>
                <span class="accent it">arrived well.</span>
            </h1>
            <p class="hero-lede">We ship from London to 42 countries. Complimentary on orders over 200 USD. Every piece is hand-wrapped in linen twine with a short letter of provenance.</p>
        </div>
        <div class="hero-meta">
            <div class="col"><div class="label">Complimentary</div><div class="val">≥ 200 USD</div></div>
            <div class="col"><div class="label">Dispatched</div><div class="val">Same day</div></div>
            <div class="col"><div class="label">Countries</div><div class="val">42</div></div>
            <div style="flex:1 1 0%;"></div>
            <button class="cart-btn" onclick="location.href='<?= url('track') ?>'">Track an order
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
            </button>
        </div>
    </div>
    <div class="hero-right">
        <div class="hero-img" style="background-image: url('<?= $img('77dfeb2f.jpg') ?>');"></div>
        <div class="hero-side-label">Wrapped in Marylebone · Sent worldwide</div>
        <div class="hero-floating-card">
            <div class="swatch"></div>
            <div class="info">
                <div class="name">Letter of provenance</div>
                <div class="desc">Hand-written · one per parcel · linen twine</div>
            </div>
            <div class="arrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 17 17 7"></path><path d="M8 7h9v9"></path></svg>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div class="num">§ 02 — Methods</div>
        <div class="title">Four ways <span class="it">to send a piece</span></div>
        <div class="meta">All packed by hand</div>
    </div>

    <div style="border-top:1px solid var(--rule);">
        <?php foreach ($methods as $i => $m): ?>
            <div style="display:grid;grid-template-columns:1.2fr 1fr 1.6fr 1fr;gap:32px;padding:28px 0;border-bottom:1px solid var(--rule);align-items:baseline;">
                <div>
                    <div class="card-name" style="font-size:22px;"><span class="it"><?= e($m['name']) ?></span></div>
                    <div class="card-cat" style="margin-top:6px;">Method № <?= str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) ?></div>
                </div>
                <div class="card-cat" style="font-family:var(--serif);font-size:15px;color:var(--ink);"><?= e($m['time']) ?></div>
                <div class="card-cat" style="font-family:var(--serif);font-size:15px;color:var(--ink);"><?= e($m['cost']) ?></div>
                <div class="card-cat" style="text-align:right;"><?= e($m['where']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="editorial">
    <div class="editorial-text">
        <div class="hero-eyebrow" style="margin-bottom:24px;">
            <span class="num">§ Notes</span>
            <span>Four small things</span>
        </div>
        <?php foreach ($notes as $n): ?>
            <div style="padding:22px 0;border-bottom:1px solid var(--rule);">
                <div class="card-cat" style="margin-bottom:8px;"><?= e($n['num']) ?> — <?= e($n['name']) ?></div>
                <div style="font-family:var(--serif);font-size:17px;line-height:1.55;color:var(--ink);"><?= e($n['body']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="editorial-img" style="background-image: url('<?= $img('c7467e05.jpg') ?>');"></div>
</section>

<section class="subscribe">
    <div class="eyebrow">✦ Still have a question</div>
    <h2>Write to <span class="it">care@maisoneden.co,</span><br>or visit us.</h2>
    <p class="t-body" style="max-width:560px;margin:24px auto 0;">Our team answers letters themselves, Monday to Saturday. Most replies come within a working day.</p>
    <form class="sub-form" method="get" action="<?= url('contact') ?>" style="gap:12px;">
        <button type="submit" class="cart-btn">Send a letter →</button>
    </form>
</section>
