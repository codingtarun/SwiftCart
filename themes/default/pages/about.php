<?php
$img = fn(string $f) => theme_asset('images/' . $f);

$workshops = [
    ['name' => 'Ceramics',  'cat' => 'Oaxaca · since MMXIX',     'count' => '22 pieces', 'img' => '4ed91b0c.jpg', 'alt' => '9a8849d6.jpg', 'tag' => null],
    ['name' => 'Textiles',  'cat' => 'Puglia · since MMXVIII',   'count' => '14 pieces', 'img' => '82e151b5.jpg', 'alt' => '16d08610.jpg', 'tag' => 'Flagship'],
    ['name' => 'Workwear',  'cat' => 'Okayama · since MMXX',     'count' => '9 pieces',  'img' => '8458bccf.jpg', 'alt' => 'c7467e05.jpg', 'tag' => null],
    ['name' => 'Furniture', 'cat' => 'Suffolk · since MMXXII',   'count' => '11 pieces', 'img' => 'ff63ec8b.jpg', 'alt' => 'd6509e29.jpg', 'tag' => 'New'],
];

$values = [
    ['name' => 'Slowly',    'cnt' => 'No more than six issues a year', 'img' => '06ab06bd.jpg', 'mod' => 'tall'],
    ['name' => 'In person', 'cnt' => 'Every workshop, visited',        'img' => '45218577.jpg', 'mod' => ''],
    ['name' => 'One at a time', 'cnt' => 'Editions of ≤ 40',            'img' => '2b620af2.jpg', 'mod' => ''],
    ['name' => 'Quietly',   'cnt' => 'Not everything must shout',      'img' => '7f60a263.jpg', 'mod' => ''],
    ['name' => 'For rooms',  'cnt' => 'Objects meant to be lived with', 'img' => 'a727ffd0.jpg', 'mod' => 'wide'],
];
?>
<section class="hero">
    <div class="hero-left">
        <div>
            <div class="hero-eyebrow">
                <span class="num">The Atelier</span>
                <span>Est. MMXVIII · Marylebone, London</span>
            </div>
            <h1 class="hero-title">
                <span class="rule-inline"></span>A small,<br>
                <span class="it">slowly growing</span><br>
                <span class="accent it">room.</span>
            </h1>
            <p class="hero-lede">Maison Èden is a rotating index of fifty-or-so pieces — ceramics, textiles, tools — sourced from workshops we have visited, cooked with, or sat quietly in. We are not a shop so much as an editor's desk.</p>
        </div>
        <div class="hero-meta">
            <div class="col"><div class="label">Founded</div><div class="val">MMXVIII</div></div>
            <div class="col"><div class="label">Workshops</div><div class="val">19 countries</div></div>
            <div class="col"><div class="label">Staff</div><div class="val">Seven</div></div>
            <div style="flex:1 1 0%;"></div>
            <button class="cart-btn" onclick="location.href='<?= url('contact') ?>'">Visit the atelier
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
            </button>
        </div>
    </div>
    <div class="hero-right">
        <div class="hero-img" style="background-image: url('<?= $img('45218577.jpg') ?>');"></div>
        <div class="hero-side-label">Marylebone · W1 · By appointment</div>
        <div class="hero-floating-card">
            <div class="swatch"></div>
            <div class="info">
                <div class="name">The editor's desk</div>
                <div class="desc">12 Chiltern Street · Mon–Sat · by appointment</div>
            </div>
            <a class="arrow" href="<?= url('contact') ?>" aria-label="Book a visit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 17 17 7"></path><path d="M8 7h9v9"></path></svg>
            </a>
        </div>
    </div>
</section>

<section class="editorial">
    <div class="editorial-text">
        <div class="hero-eyebrow" style="margin-bottom:24px;">
            <span class="num">§ The Founder</span>
            <span>Oona Vasquez</span>
        </div>
        <blockquote class="quote">"We do not sell objects so much as <span class="it">admit them</span>, one by one, into a slowly growing room. The index is small on purpose — we would rather list a piece once, and <span class="it">properly</span>, than a hundred times and lazily."</blockquote>
        <div class="by">— Oona Vasquez, Founder &amp; Editor</div>
    </div>
    <div class="editorial-img" style="background-image: url('<?= $img('8458bccf.jpg') ?>');"></div>
</section>

<section class="section">
    <div class="section-head">
        <div class="num">§ 02 — Workshops</div>
        <div class="title">Rooms we <span class="it">have visited</span></div>
        <div class="meta">19 countries · 42 makers</div>
    </div>
    <div class="grid-4">
        <?php foreach ($workshops as $w): ?>
            <article class="card">
                <div class="card-img">
                    <div class="img-layer" style="background-image: url('<?= $img($w['img']) ?>');"></div>
                    <div class="img-layer alt" style="background-image: url('<?= $img($w['alt']) ?>');"></div>
                    <?php if ($w['tag']): ?>
                        <span class="card-tag<?= $w['tag'] === 'New' ? ' accent' : '' ?>"><?= e($w['tag']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="card-meta">
                    <div>
                        <div class="card-name"><span class="it"><?= e($w['name']) ?></span></div>
                        <div class="card-cat"><?= e($w['cat']) ?></div>
                    </div>
                    <div class="card-price"><span class="currency"><?= e($w['count']) ?></span></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="section-head">
        <div class="num">§ 03 — Principles</div>
        <div class="title">What we <span class="it">hold close</span></div>
        <div class="meta">Five · non-negotiable</div>
    </div>
    <div class="bento">
        <?php foreach ($values as $v): ?>
            <div class="bento-cell <?= e($v['mod']) ?>">
                <div class="bento-img" style="background-image: url('<?= $img($v['img']) ?>');"></div>
                <div class="bento-label">
                    <div class="name"><span class="it"><?= e($v['name']) ?></span></div>
                    <div class="cnt"><?= e($v['cnt']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="subscribe">
    <div class="eyebrow">✦ Visit &amp; Correspondence</div>
    <h2>Come to <span class="it">Chiltern Street,</span><br>or write to us.</h2>
    <p class="t-body" style="max-width:560px;margin:24px auto 0;">Appointments Monday to Saturday. The Correspondence — our twice-a-season letter — goes out no more than six times a year.</p>
    <form class="sub-form" method="POST" action="<?= url('newsletter/subscribe') ?>">
        <input name="email" type="email" placeholder="your.address@domain" required>
        <button type="submit">Subscribe →</button>
    </form>
</section>
