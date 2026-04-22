<?php
$img  = fn(string $f) => theme_asset('images/' . $f);
$path = $_SERVER['REQUEST_URI'] ?? '/';
?>
<section class="hero">
    <div class="hero-left">
        <div>
            <div class="hero-eyebrow">
                <span class="num">Error 404</span>
                <span>Page unfiled · <?= e($path) ?></span>
            </div>

            <h1 class="hero-title">
                <span class="rule-inline"></span>Not,<br>
                <span class="it">for now,</span> in the<br>
                <span class="accent it">catalogue.</span>
            </h1>

            <p class="hero-lede">The page you were looking for isn't in this issue. It may have been moved to the archive, re-shelved under a different room, or never quite made it past the editor's desk.</p>
        </div>

        <div class="hero-meta">
            <div class="col"><div class="label">Status</div><div class="val">404</div></div>
            <div class="col"><div class="label">Issue</div><div class="val">Nº 07</div></div>
            <div class="col"><div class="label">Next release</div><div class="val">12 May</div></div>
            <div style="flex:1 1 0%;"></div>
            <button class="cart-btn" onclick="location.href='<?= url('/') ?>'">Return to the index
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
            </button>
        </div>
    </div>

    <div class="hero-right">
        <div class="hero-img" style="background-image: url('<?= $img('2b620af2.jpg') ?>');"></div>
        <div class="hero-side-label">Maison Èden · Issue Nº 07 · Mislaid</div>
        <div class="hero-floating-card">
            <div class="swatch"></div>
            <div class="info">
                <div class="name">Mislaid page</div>
                <div class="desc"><?= e($path) ?> · not found · 0 results</div>
            </div>
            <a class="arrow" href="<?= url('products') ?>" aria-label="Browse all objects">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 17 17 7"></path><path d="M8 7h9v9"></path></svg>
            </a>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div class="num">§ Elsewhere</div>
        <div class="title">Perhaps <span class="it">you meant</span></div>
        <div class="meta">Four places to look</div>
    </div>
    <div class="grid-4">
        <a class="card" href="<?= url('products') ?>">
            <div class="card-img">
                <div class="img-layer" style="background-image: url('<?= $img('82e151b5.jpg') ?>');"></div>
                <div class="img-layer alt" style="background-image: url('<?= $img('16d08610.jpg') ?>');"></div>
            </div>
            <div class="card-meta">
                <div>
                    <div class="card-name"><span class="it">All objects</span></div>
                    <div class="card-cat">The current catalogue · 84 pieces</div>
                </div>
                <div class="card-price"><span class="currency">→</span></div>
            </div>
        </a>
        <a class="card" href="<?= url('products?sort=new') ?>">
            <div class="card-img">
                <div class="img-layer" style="background-image: url('<?= $img('4ed91b0c.jpg') ?>');"></div>
                <div class="img-layer alt" style="background-image: url('<?= $img('9a8849d6.jpg') ?>');"></div>
            </div>
            <div class="card-meta">
                <div>
                    <div class="card-name"><span class="it">Newly catalogued</span></div>
                    <div class="card-cat">Recent additions</div>
                </div>
                <div class="card-price"><span class="currency">→</span></div>
            </div>
        </a>
        <a class="card" href="<?= url('products?tag=editions') ?>">
            <div class="card-img">
                <div class="img-layer" style="background-image: url('<?= $img('ff63ec8b.jpg') ?>');"></div>
                <div class="img-layer alt" style="background-image: url('<?= $img('d2991fbb.jpg') ?>');"></div>
            </div>
            <div class="card-meta">
                <div>
                    <div class="card-name"><span class="it">Editions</span></div>
                    <div class="card-cat">Limited · ≤ 40 per piece</div>
                </div>
                <div class="card-price"><span class="currency">→</span></div>
            </div>
        </a>
        <a class="card" href="<?= url('contact') ?>">
            <div class="card-img">
                <div class="img-layer" style="background-image: url('<?= $img('06ab06bd.jpg') ?>');"></div>
                <div class="img-layer alt" style="background-image: url('<?= $img('06ab06bd.jpg') ?>');"></div>
            </div>
            <div class="card-meta">
                <div>
                    <div class="card-name"><span class="it">Write to us</span></div>
                    <div class="card-cat">Marylebone, London · by appointment</div>
                </div>
                <div class="card-price"><span class="currency">→</span></div>
            </div>
        </a>
    </div>
</section>
