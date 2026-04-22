<?php $img = fn(string $f) => theme_asset('images/' . $f); ?>
<section class="hero">
    <div class="hero-left">
        <div>
            <div class="hero-eyebrow">
                <span class="num">Correspondence</span>
                <span>By letter · by appointment</span>
            </div>
            <h1 class="hero-title">
                <span class="rule-inline"></span>Write to,<br>
                <span class="it">or visit,</span><br>
                <span class="accent it">the atelier.</span>
            </h1>
            <p class="hero-lede">We keep one desk at Chiltern Street and answer letters ourselves. No ticket queues, no auto-replies. Expect a reply within a working day.</p>
        </div>
        <div class="hero-meta">
            <div class="col"><div class="label">Post</div><div class="val">12 Chiltern Street</div></div>
            <div class="col"><div class="label">By phone</div><div class="val">+44 20 7183 4122</div></div>
            <div class="col"><div class="label">Hours</div><div class="val">Mon–Sat</div></div>
        </div>
    </div>
    <div class="hero-right">
        <div class="hero-img" style="background-image: url('<?= $img('45218577.jpg') ?>');"></div>
        <div class="hero-side-label">Marylebone · London · W1U 7QB</div>
        <div class="hero-floating-card">
            <div class="swatch"></div>
            <div class="info">
                <div class="name">By appointment</div>
                <div class="desc">hello@maisoneden.co · Mon–Sat · 10–18</div>
            </div>
            <a class="arrow" href="mailto:hello@maisoneden.co" aria-label="Email us">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 17 17 7"></path><path d="M8 7h9v9"></path></svg>
            </a>
        </div>
    </div>
</section>

<section class="editorial">
    <div class="editorial-text">
        <div class="hero-eyebrow" style="margin-bottom:24px;">
            <span class="num">§ Send a letter</span>
            <span>Reply within a working day</span>
        </div>

        <?php if (isset($_GET['sent'])): ?>
            <blockquote class="quote" style="font-size:28px;">
                Thank you. <span class="it">Your letter has been received</span> — we will reply shortly.
            </blockquote>
            <div class="by" style="margin-top:24px;">
                <a class="notfound-secondary" href="<?= url('/') ?>" style="font-family:var(--mono);font-size:11px;letter-spacing:.25em;text-transform:uppercase;color:var(--ink);text-decoration:none;border-bottom:1px solid var(--ink);padding-bottom:2px;">Return to the index →</a>
            </div>
        <?php else: ?>
            <form class="sub-form" method="POST" action="<?= url('contact') ?>" style="flex-direction:column;align-items:stretch;gap:18px;max-width:none;">
                <input type="hidden" name="_csrf" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

                <div class="col"><div class="label">Name</div>
                    <input name="name" required placeholder="Your name" style="background:transparent;border:0;border-bottom:1px solid var(--rule);padding:10px 0;font:400 16px/1.4 var(--serif);color:var(--ink);outline:none;width:100%;">
                </div>
                <div class="col"><div class="label">Email</div>
                    <input name="email" type="email" required placeholder="your.address@domain" style="background:transparent;border:0;border-bottom:1px solid var(--rule);padding:10px 0;font:400 16px/1.4 var(--serif);color:var(--ink);outline:none;width:100%;">
                </div>
                <div class="col"><div class="label">Subject</div>
                    <select name="subject" required style="background:transparent;border:0;border-bottom:1px solid var(--rule);padding:10px 0;font:400 16px/1.4 var(--serif);color:var(--ink);outline:none;width:100%;">
                        <option value="general">General enquiry</option>
                        <option value="order">An order</option>
                        <option value="workshop">Visiting the atelier</option>
                        <option value="trade">Trade &amp; wholesale</option>
                        <option value="press">Press &amp; journal</option>
                    </select>
                </div>
                <div class="col"><div class="label">Letter</div>
                    <textarea name="message" rows="6" required placeholder="A few lines will do." style="background:transparent;border:0;border-bottom:1px solid var(--rule);padding:10px 0;font:400 16px/1.5 var(--serif);color:var(--ink);outline:none;width:100%;resize:vertical;"></textarea>
                </div>

                <button type="submit" class="cart-btn" style="align-self:flex-start;margin-top:8px;">Send the letter
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
                </button>
            </form>
        <?php endif; ?>
    </div>
    <div class="editorial-img" style="background-image: url('<?= $img('2b620af2.jpg') ?>');"></div>
</section>

<section class="section">
    <div class="section-head">
        <div class="num">§ Elsewhere</div>
        <div class="title">Other <span class="it">ways to find us</span></div>
        <div class="meta">Three desks · one letter</div>
    </div>
    <div class="grid-4">
        <article class="card">
            <div class="card-img">
                <div class="img-layer" style="background-image: url('<?= $img('82e151b5.jpg') ?>');"></div>
                <div class="img-layer alt" style="background-image: url('<?= $img('16d08610.jpg') ?>');"></div>
            </div>
            <div class="card-meta">
                <div>
                    <div class="card-name"><span class="it">Atelier visits</span></div>
                    <div class="card-cat">Marylebone · by appointment</div>
                </div>
                <div class="card-price"><span class="currency">→</span></div>
            </div>
        </article>
        <article class="card">
            <div class="card-img">
                <div class="img-layer" style="background-image: url('<?= $img('4ed91b0c.jpg') ?>');"></div>
                <div class="img-layer alt" style="background-image: url('<?= $img('9a8849d6.jpg') ?>');"></div>
            </div>
            <div class="card-meta">
                <div>
                    <div class="card-name"><span class="it">Trade &amp; press</span></div>
                    <div class="card-cat">press@maisoneden.co</div>
                </div>
                <div class="card-price"><span class="currency">→</span></div>
            </div>
        </article>
        <article class="card">
            <div class="card-img">
                <div class="img-layer" style="background-image: url('<?= $img('06ab06bd.jpg') ?>');"></div>
                <div class="img-layer alt" style="background-image: url('<?= $img('06ab06bd.jpg') ?>');"></div>
            </div>
            <div class="card-meta">
                <div>
                    <div class="card-name"><span class="it">Orders &amp; care</span></div>
                    <div class="card-cat">care@maisoneden.co</div>
                </div>
                <div class="card-price"><span class="currency">→</span></div>
            </div>
        </article>
        <article class="card">
            <div class="card-img">
                <div class="img-layer" style="background-image: url('<?= $img('ff63ec8b.jpg') ?>');"></div>
                <div class="img-layer alt" style="background-image: url('<?= $img('d2991fbb.jpg') ?>');"></div>
            </div>
            <div class="card-meta">
                <div>
                    <div class="card-name"><span class="it">Workshop visits</span></div>
                    <div class="card-cat">By invitation · twice a year</div>
                </div>
                <div class="card-price"><span class="currency">→</span></div>
            </div>
        </article>
    </div>
</section>
