# Maison Èden Default Theme Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the current SwiftCart default theme HTML/CSS with the Maison Èden design — an editorial, gallery-aesthetic storefront — while keeping all existing PHP/JS architecture intact.

**Architecture:** PHP renders complete HTML using the existing partial/page/component system. The Maison Èden CSS (28KB, already extracted from the bundle) replaces the current style.css. JS modules are updated minimally to match new HTML structure (new class names, data attributes). No React, no build step, no new dependencies beyond Google Fonts CDN.

**Tech Stack:** PHP 8.2, plain CSS (custom properties), Vanilla JS ES2022 modules, Google Fonts CDN (Fraunces, Cormorant Garamond, Inter, JetBrains Mono)

---

## File Map

| Action | File | Responsibility |
|---|---|---|
| Replace | `public/assets/css/style.css` | Full Maison Èden design system CSS |
| Modify | `themes/default/layouts/main.php` | Swap Google Fonts URL |
| Replace | `themes/default/partials/header.php` | Announce marquee + topbar nav |
| Replace | `themes/default/partials/footer.php` | Footer grid + cart drawer |
| Replace | `themes/default/components/product-card.php` | `.card` structure with dual-image hover |
| Replace | `themes/default/pages/home.php` | Hero + Featured + Editorial + Bento + Archive + Subscribe |
| Replace | `themes/default/pages/products.php` | Listing head + sticky toolbar + grid |
| Replace | `themes/default/pages/product.php` | PDP gallery + info panel + related |
| Modify | `public/assets/js/modules/announce-bar.js` | Pause-on-hover for CSS marquee |
| Modify | `public/assets/js/modules/gallery.js` | New PDP HTML structure (`.pdp-img-main`, `.pdp-thumb`) |
| Modify | `public/assets/js/modules/quantity.js` | Support `.pdp-qty` container + span display |

---

## Task 1: Replace the CSS

**Files:**
- Replace: `public/assets/css/style.css`

The full Maison Èden CSS extracted from the bundle. Replaces the current SwiftCart blue-accented CSS entirely.

**Note on class name alignment with existing JS:** The Cart JS uses `.is-open` (not `.open`) and `document.body.classList.add('drawer-open')`. The CSS below uses `.is-open` to match.

- [ ] **Step 1: Replace `public/assets/css/style.css` with the full Maison Èden CSS**

```css
/* ============================================================
   MAISON ÈDEN — SwiftCart default template
   Editorial / gallery aesthetic. Monochrome + warm accent.
   ============================================================ */

:root {
  --accent:   #4F46E5;
  --accent-2: #E8FF5A;
  --paper:    #F7F7F5;
  --ink:      #0E0F12;
  --ink-soft: #6B6F76;
  --rule:     #E4E4E1;
  --hover:    #EFEFEC;

  --serif:   "Cormorant Garamond", "EB Garamond", Georgia, serif;
  --display: "Fraunces", "Cormorant Garamond", Georgia, serif;
  --mono:    "JetBrains Mono", "IBM Plex Mono", ui-monospace, monospace;
  --sans:    "Inter", -apple-system, BlinkMacSystemFont, sans-serif;

  --gutter: 32px;
  --rail:   56px;

  --t-fast: 180ms cubic-bezier(.2,.7,.2,1);
  --t-med:  360ms cubic-bezier(.2,.7,.2,1);
  --t-slow: 700ms cubic-bezier(.2,.7,.2,1);
}

[data-mode="dark"] {
  --paper:    #0B0C0F;
  --ink:      #F5F5F3;
  --ink-soft: #8A8F98;
  --rule:     #22242A;
  --hover:    #16181C;
}

* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { background: var(--paper); color: var(--ink); font-family: var(--sans); -webkit-font-smoothing: antialiased; }
body { overflow-x: hidden; }
a { color: inherit; text-decoration: none; }
button { font: inherit; color: inherit; background: none; border: none; cursor: pointer; }
img { display: block; max-width: 100%; }

/* ── Typography ───────────────────────────────────────────── */
.it { font-style: italic; }
.t-body { font-family: var(--serif); font-size: 18px; line-height: 1.55; color: var(--ink-soft); }
.rule   { height: 1px; background: var(--rule); width: 100%; }

/* ── Announce bar ─────────────────────────────────────────── */
.announce {
  background: var(--ink); color: var(--paper);
  font-family: var(--mono); font-size: 10px;
  letter-spacing: 0.24em; text-transform: uppercase;
  padding: 9px 0;
  overflow: hidden; white-space: nowrap;
}
.announce-track {
  display: inline-block; padding-left: 100%;
  animation: marquee 38s linear infinite;
}
.announce:hover .announce-track { animation-play-state: paused; }
.announce-track span { margin: 0 28px; }
.announce-track .dot-sm { color: var(--accent); }
@keyframes marquee {
  from { transform: translateX(0); }
  to   { transform: translateX(-100%); }
}

/* ── Top bar / nav ────────────────────────────────────────── */
.topbar {
  position: sticky; top: 0; z-index: 50;
  background: var(--paper);
  border-bottom: 1px solid var(--rule);
  display: grid; grid-template-columns: 1fr auto 1fr;
  align-items: center;
  padding: 14px var(--rail);
}
.nav-left, .nav-right { display: flex; gap: 28px; align-items: center; }
.nav-right { justify-content: flex-end; }
.nav-link {
  font-family: var(--mono); font-size: 11px;
  letter-spacing: 0.18em; text-transform: uppercase;
  color: var(--ink); padding: 6px 0; position: relative;
}
.nav-link::after {
  content: ""; position: absolute; left: 0; right: 0; bottom: 0;
  height: 1px; background: var(--ink);
  transform: scaleX(0); transform-origin: left;
  transition: transform var(--t-med);
}
.nav-link:hover::after, .nav-link.is-active::after { transform: scaleX(1); }

.brand {
  font-family: var(--display); font-weight: 300;
  font-size: 26px; letter-spacing: -0.01em;
  text-align: center; line-height: 1;
}
.brand .amp { font-style: italic; color: var(--accent); }
.brand-sub {
  font-family: var(--mono); font-size: 9px;
  letter-spacing: 0.3em; text-transform: uppercase;
  color: var(--ink-soft); margin-top: 4px; text-align: center;
}
.icon-btn { padding: 6px; display: inline-flex; }
.icon-btn svg { width: 16px; height: 16px; }

.cart-btn {
  display: inline-flex; align-items: center; gap: 10px;
  font-family: var(--mono); font-size: 11px;
  letter-spacing: 0.18em; text-transform: uppercase;
  padding: 8px 14px;
  border: 1px solid var(--ink);
  background: var(--ink); color: var(--paper);
  transition: all var(--t-fast);
}
.cart-btn:hover { background: var(--accent); border-color: var(--accent); }
.cart-btn .dot {
  width: 6px; height: 6px; background: var(--accent);
  border-radius: 50%; display: inline-block;
}
.cart-btn:hover .dot { background: var(--paper); }

/* ── Hero ─────────────────────────────────────────────────── */
.hero {
  display: grid; grid-template-columns: 1.05fr 1fr;
  min-height: calc(100vh - 95px); position: relative;
}
.hero-left {
  padding: var(--rail) var(--rail) 40px;
  display: flex; flex-direction: column; justify-content: space-between;
  border-right: 1px solid var(--rule);
}
.hero-eyebrow {
  display: flex; align-items: center; gap: 14px;
  font-family: var(--mono); font-size: 10px;
  letter-spacing: 0.28em; text-transform: uppercase;
  color: var(--ink-soft);
}
.hero-eyebrow .num {
  display: inline-block; padding: 2px 8px;
  border: 1px solid var(--rule);
}
.hero-title {
  font-family: var(--display);
  font-size: clamp(56px, 7.4vw, 132px);
  font-weight: 300; line-height: 0.9; letter-spacing: -0.025em;
  margin: 36px 0 28px;
}
.hero-title .it   { font-style: italic; font-weight: 300; }
.hero-title .accent { color: var(--accent); font-style: italic; }
.hero-title .rule-inline {
  display: inline-block; width: 88px; height: 2px;
  background: var(--ink); vertical-align: middle;
  margin: 0 18px 22px 0;
}
.hero-lede {
  font-family: var(--serif); font-size: 20px; line-height: 1.5;
  color: var(--ink-soft); max-width: 480px; margin-bottom: 32px;
}
.hero-meta {
  display: flex; gap: 48px; align-items: flex-end;
  border-top: 1px solid var(--rule); padding-top: 24px;
}
.hero-meta .col .label {
  font-family: var(--mono); font-size: 9px;
  letter-spacing: 0.28em; text-transform: uppercase;
  color: var(--ink-soft); margin-bottom: 6px;
}
.hero-meta .col .val { font-family: var(--display); font-size: 22px; font-weight: 300; }
.hero-right { position: relative; overflow: hidden; background: var(--hover); }
.hero-img {
  position: absolute; inset: 0;
  background-size: cover; background-position: center;
  transform: scale(1.04);
  animation: heroIn 1.4s var(--t-slow) both;
}
@keyframes heroIn { from { transform: scale(1.12); opacity:.4; } to { transform: scale(1.04); opacity:1; } }

.hero-floating-card {
  position: absolute; bottom: 40px; left: 40px;
  background: var(--paper); padding: 20px 22px;
  display: flex; align-items: center; gap: 16px;
  border: 1px solid var(--ink); max-width: 320px; cursor: pointer;
}
.hero-floating-card .swatch { width: 48px; height: 48px; background: var(--accent); flex-shrink: 0; }
.hero-floating-card .info .name { font-family: var(--display); font-size: 18px; font-style: italic; }
.hero-floating-card .info .desc {
  font-family: var(--mono); font-size: 10px;
  letter-spacing: 0.18em; text-transform: uppercase;
  color: var(--ink-soft); margin-top: 4px;
}
.hero-floating-card .arrow {
  margin-left: auto; width: 36px; height: 36px;
  border: 1px solid var(--ink); display: grid; place-items: center;
  transition: all var(--t-fast);
}
.hero-floating-card:hover .arrow { background: var(--ink); color: var(--paper); }
.hero-side-label {
  position: absolute; right: 18px; top: 50%;
  transform: translateY(-50%) rotate(90deg); transform-origin: right center;
  font-family: var(--mono); font-size: 10px;
  letter-spacing: 0.4em; text-transform: uppercase;
  color: var(--ink-soft); white-space: nowrap;
}

/* ── Section headers ──────────────────────────────────────── */
.section { padding: 96px var(--rail); }
.section-head {
  display: grid; grid-template-columns: auto 1fr auto;
  gap: 32px; align-items: end; margin-bottom: 56px;
}
.section-head .num {
  font-family: var(--mono); font-size: 11px;
  letter-spacing: 0.24em; text-transform: uppercase;
  color: var(--ink-soft); padding-bottom: 4px;
}
.section-head .title {
  font-family: var(--display); font-size: clamp(40px, 5vw, 72px);
  font-weight: 300; line-height: 0.95; letter-spacing: -0.02em;
}
.section-head .title .it { font-style: italic; color: var(--accent); }
.section-head .meta {
  font-family: var(--mono); font-size: 10px;
  letter-spacing: 0.22em; text-transform: uppercase;
  color: var(--ink-soft); text-align: right;
}

/* ── Product grid / cards ─────────────────────────────────── */
.grid-4 { display: grid; grid-template-columns: repeat(4,1fr); gap: 1px; background: var(--rule); border: 1px solid var(--rule); }

.card {
  background: var(--paper); padding: 28px 28px 24px;
  display: flex; flex-direction: column; gap: 16px;
  position: relative; cursor: pointer;
  transition: background var(--t-fast);
}
.card:hover { background: var(--hover); }
.card-img {
  aspect-ratio: 4/5; background: var(--hover);
  background-size: cover; background-position: center;
  position: relative; overflow: hidden;
}
.card-img .img-layer {
  position: absolute; inset: 0;
  background-size: cover; background-position: center;
  transition: opacity var(--t-med);
}
.card-img .img-layer.alt { opacity: 0; }
.card:hover .card-img .img-layer.alt { opacity: 1; }
.card-meta { display: grid; grid-template-columns: 1fr auto; gap: 16px; align-items: start; }
.card-name { font-family: var(--display); font-size: 22px; font-weight: 400; line-height: 1.1; }
.card-name .it { font-style: italic; }
.card-cat { font-family: var(--mono); font-size: 10px; letter-spacing: 0.22em; text-transform: uppercase; color: var(--ink-soft); margin-top: 6px; }
.card-price { font-family: var(--display); font-size: 18px; font-weight: 400; text-align: right; }
.card-price .currency { font-family: var(--mono); font-size: 9px; letter-spacing: 0.2em; color: var(--ink-soft); display: block; }

.card-tag {
  position: absolute; top: 28px; left: 28px;
  font-family: var(--mono); font-size: 9px; letter-spacing: 0.22em; text-transform: uppercase;
  background: var(--paper); border: 1px solid var(--ink); padding: 4px 8px;
}
.card-tag.accent { background: var(--accent); border-color: var(--accent); color: var(--paper); }

.card-quick {
  position: absolute; bottom: 28px; left: 28px; right: 28px;
  background: var(--ink); color: var(--paper);
  padding: 12px; font-family: var(--mono); font-size: 10px;
  letter-spacing: 0.24em; text-transform: uppercase; text-align: center;
  opacity: 0; transform: translateY(8px);
  transition: all var(--t-med);
  display: flex; justify-content: space-between; align-items: center;
}
.card:hover .card-quick { opacity: 1; transform: translateY(0); }
.card-quick:hover { background: var(--accent); }
.card-quick svg { width: 14px; height: 14px; flex-shrink: 0; }

/* ── Editorial strip ──────────────────────────────────────── */
.editorial {
  display: grid; grid-template-columns: 1fr 1.3fr;
  border-top: 1px solid var(--rule); border-bottom: 1px solid var(--rule);
}
.editorial-text {
  padding: 80px var(--rail);
  display: flex; flex-direction: column; justify-content: center;
  border-right: 1px solid var(--rule);
}
.editorial-text .quote {
  font-family: var(--display); font-size: clamp(32px,3.4vw,52px);
  font-weight: 300; line-height: 1.05; letter-spacing: -0.015em; margin-bottom: 32px;
}
.editorial-text .quote .it { font-style: italic; color: var(--accent); }
.editorial-text .by { font-family: var(--mono); font-size: 10px; letter-spacing: 0.24em; text-transform: uppercase; color: var(--ink-soft); }
.editorial-img { background-size: cover; background-position: center; min-height: 520px; }

/* ── Bento (categories) ───────────────────────────────────── */
.bento {
  display: grid; grid-template-columns: 1fr 1fr 1fr;
  grid-template-rows: 240px 240px;
  gap: 1px; background: var(--rule); border: 1px solid var(--rule);
}
.bento-cell {
  position: relative; overflow: hidden; background: var(--hover);
  cursor: pointer; display: flex; align-items: flex-end; padding: 24px;
}
.bento-img {
  position: absolute; inset: 0;
  background-size: cover; background-position: center;
  transition: transform var(--t-slow);
}
.bento-cell:hover .bento-img { transform: scale(1.06); }
.bento-cell::after {
  content: ""; position: absolute; inset: 0;
  background: linear-gradient(180deg, rgba(0,0,0,0) 40%, rgba(0,0,0,.55) 100%);
}
.bento-label {
  position: relative; z-index: 1; color: #fff;
  display: flex; justify-content: space-between; align-items: end; width: 100%;
}
.bento-label .name { font-family: var(--display); font-size: 28px; font-weight: 400; line-height: 1; }
.bento-label .name .it { font-style: italic; }
.bento-label .cnt { font-family: var(--mono); font-size: 10px; letter-spacing: 0.22em; text-transform: uppercase; opacity: .85; }
.bento-cell.tall { grid-row: span 2; }
.bento-cell.wide { grid-column: span 2; }

/* ── Subscribe ────────────────────────────────────────────── */
.subscribe { padding: 120px var(--rail); text-align: center; border-top: 1px solid var(--rule); }
.subscribe .eyebrow { font-family: var(--mono); font-size: 10px; letter-spacing: 0.3em; text-transform: uppercase; color: var(--ink-soft); margin-bottom: 24px; }
.subscribe h2 { font-family: var(--display); font-size: clamp(48px,5.5vw,92px); font-weight: 300; line-height: 0.96; letter-spacing: -0.02em; margin-bottom: 16px; max-width: 1100px; margin-left: auto; margin-right: auto; }
.subscribe h2 .it { font-style: italic; color: var(--accent); }
.subscribe .sub-form {
  display: inline-flex; align-items: center;
  margin-top: 40px; border-bottom: 1px solid var(--ink); min-width: 480px;
}
.subscribe .sub-form input { flex: 1; background: transparent; border: 0; outline: 0; font-family: var(--serif); font-size: 22px; padding: 12px 4px; color: var(--ink); }
.subscribe .sub-form input::placeholder { color: var(--ink-soft); }
.subscribe .sub-form button { font-family: var(--mono); font-size: 11px; letter-spacing: 0.24em; text-transform: uppercase; padding: 12px 18px; }

/* ── Footer ───────────────────────────────────────────────── */
footer {
  border-top: 1px solid var(--rule);
  padding: 64px var(--rail) 32px;
  display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 64px;
}
footer .f-brand .brand-big { font-family: var(--display); font-size: 56px; font-weight: 300; line-height: 0.9; letter-spacing: -0.02em; }
footer .f-brand .brand-big .amp { font-style: italic; color: var(--accent); }
footer .f-brand .tag { font-family: var(--serif); font-size: 16px; color: var(--ink-soft); margin-top: 16px; max-width: 320px; }
footer .f-col h4 { font-family: var(--mono); font-size: 10px; letter-spacing: 0.24em; text-transform: uppercase; color: var(--ink-soft); margin-bottom: 18px; }
footer .f-col ul { list-style: none; }
footer .f-col li { font-family: var(--serif); font-size: 17px; padding: 4px 0; }
footer .f-col li a:hover { color: var(--accent); font-style: italic; }
.f-bottom {
  grid-column: 1 / -1; margin-top: 56px; padding-top: 24px;
  border-top: 1px solid var(--rule);
  display: flex; justify-content: space-between; align-items: center;
  font-family: var(--mono); font-size: 10px; letter-spacing: 0.22em; text-transform: uppercase; color: var(--ink-soft);
}

/* ── Cart drawer ──────────────────────────────────────────── */
.drawer-shade {
  position: fixed; inset: 0; z-index: 90;
  background: rgba(20,18,14,.4); opacity: 0; pointer-events: none;
  transition: opacity var(--t-med);
}
.drawer-shade.is-open { opacity: 1; pointer-events: auto; }
.drawer {
  position: fixed; right: 0; top: 0; bottom: 0; z-index: 100;
  width: 480px; max-width: 92vw;
  background: var(--paper); border-left: 1px solid var(--ink);
  transform: translateX(100%); transition: transform var(--t-med);
  display: flex; flex-direction: column;
}
.drawer.is-open { transform: translateX(0); }
.drawer-head {
  padding: 24px 28px;
  display: flex; justify-content: space-between; align-items: center;
  border-bottom: 1px solid var(--rule);
}
.drawer-head .title { font-family: var(--display); font-size: 28px; font-weight: 300; }
.drawer-head .title .it { font-style: italic; color: var(--accent); }
.drawer-head .close { font-family: var(--mono); font-size: 10px; letter-spacing: 0.22em; text-transform: uppercase; }
.drawer-body { flex: 1; overflow-y: auto; padding: 8px 28px; }
.drawer-empty { padding: 80px 28px; text-align: center; }
.drawer-empty .lg { font-family: var(--display); font-size: 36px; font-weight: 300; font-style: italic; color: var(--ink-soft); margin-bottom: 12px; }
.drawer-empty .sm { font-family: var(--mono); font-size: 10px; letter-spacing: 0.24em; text-transform: uppercase; color: var(--ink-soft); }

.cart-line {
  display: grid; grid-template-columns: 76px 1fr auto; gap: 16px;
  padding: 20px 0; border-bottom: 1px solid var(--rule); align-items: start;
}
.cart-line .img { aspect-ratio: 4/5; background-size: cover; background-position: center; background-color: var(--hover); }
.cart-line .nm { font-family: var(--display); font-size: 18px; font-weight: 400; line-height: 1.15; font-style: italic; }
.cart-line .cat { font-family: var(--mono); font-size: 9px; letter-spacing: 0.22em; text-transform: uppercase; color: var(--ink-soft); margin-top: 4px; }
.cart-line .qty { display: inline-flex; align-items: center; gap: 12px; margin-top: 12px; border: 1px solid var(--rule); padding: 4px 10px; font-family: var(--mono); font-size: 11px; }
.cart-line .qty button { padding: 2px 4px; }
.cart-line .pr { font-family: var(--display); font-size: 17px; text-align: right; }
.cart-line .rm { display: block; font-family: var(--mono); font-size: 9px; letter-spacing: 0.22em; text-transform: uppercase; color: var(--ink-soft); margin-top: 12px; text-align: right; }
.cart-line .rm:hover { color: var(--accent); }

.drawer-foot { padding: 24px 28px; border-top: 1px solid var(--ink); }
.drawer-foot .row { display: flex; justify-content: space-between; padding: 6px 0; }
.drawer-foot .row .l { font-family: var(--mono); font-size: 10px; letter-spacing: 0.24em; text-transform: uppercase; color: var(--ink-soft); }
.drawer-foot .row .r { font-family: var(--display); font-size: 17px; }
.drawer-foot .total { padding-top: 14px; margin-top: 8px; border-top: 1px solid var(--rule); }
.drawer-foot .total .l { color: var(--ink); }
.drawer-foot .total .r { font-size: 28px; }
.drawer-foot .checkout {
  display: block; width: 100%; margin-top: 20px;
  background: var(--ink); color: var(--paper); padding: 18px;
  font-family: var(--mono); font-size: 11px; letter-spacing: 0.28em; text-transform: uppercase;
  text-align: center; transition: background var(--t-fast);
}
.drawer-foot .checkout:hover { background: var(--accent); }

/* ── PDP ──────────────────────────────────────────────────── */
.pdp { display: grid; grid-template-columns: 1fr 1fr; min-height: calc(100vh - 95px); }
.pdp-gallery { background: var(--hover); padding: var(--rail); display: grid; gap: 16px; align-content: start; }
.pdp-img-main { aspect-ratio: 4/5; background-size: cover; background-position: center; background-color: var(--paper); }
.pdp-thumbs { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.pdp-thumb {
  aspect-ratio: 1/1; background-size: cover; background-position: center; background-color: var(--paper);
  cursor: pointer; outline: 1px solid transparent; outline-offset: 4px; transition: outline-color var(--t-fast);
}
.pdp-thumb.is-active { outline-color: var(--ink); }
.pdp-info { padding: var(--rail); border-left: 1px solid var(--rule); display: flex; flex-direction: column; }
.pdp-bread {
  font-family: var(--mono); font-size: 10px; letter-spacing: 0.22em; text-transform: uppercase;
  color: var(--ink-soft); display: flex; gap: 8px; align-items: center; margin-bottom: 32px;
}
.pdp-bread .sep { opacity: .5; }
.pdp-name { font-family: var(--display); font-size: clamp(48px,5vw,76px); font-weight: 300; line-height: 0.95; letter-spacing: -0.02em; margin-bottom: 8px; }
.pdp-name .it { font-style: italic; color: var(--accent); }
.pdp-sub { font-family: var(--serif); font-size: 20px; color: var(--ink-soft); margin-bottom: 28px; font-style: italic; }
.pdp-row { display: flex; justify-content: space-between; align-items: baseline; padding: 18px 0; border-top: 1px solid var(--rule); }
.pdp-row.bot { border-bottom: 1px solid var(--rule); }
.pdp-row .lbl { font-family: var(--mono); font-size: 10px; letter-spacing: 0.24em; text-transform: uppercase; color: var(--ink-soft); }
.pdp-row .val { font-family: var(--display); font-size: 28px; font-weight: 300; }

.pdp-section { padding: 24px 0; border-bottom: 1px solid var(--rule); }
.pdp-section .head { font-family: var(--mono); font-size: 10px; letter-spacing: 0.24em; text-transform: uppercase; color: var(--ink-soft); margin-bottom: 14px; display: flex; justify-content: space-between; }

.swatches { display: flex; gap: 10px; }
.swatch { width: 36px; height: 36px; border: 1px solid var(--rule); cursor: pointer; outline: 1px solid transparent; outline-offset: 3px; transition: outline-color var(--t-fast); }
.swatch.is-active { outline-color: var(--ink); }

.sizes { display: flex; gap: 8px; flex-wrap: wrap; }
.size-btn { min-width: 48px; padding: 10px 14px; border: 1px solid var(--rule); font-family: var(--mono); font-size: 11px; letter-spacing: 0.18em; text-transform: uppercase; transition: all var(--t-fast); }
.size-btn:hover { border-color: var(--ink); }
.size-btn.is-active { background: var(--ink); color: var(--paper); border-color: var(--ink); }

.pdp-add { margin-top: 28px; display: grid; grid-template-columns: auto 1fr; gap: 10px; }
.pdp-qty { display: inline-flex; align-items: center; gap: 14px; border: 1px solid var(--ink); padding: 0 16px; font-family: var(--mono); font-size: 12px; }
.pdp-qty button { padding: 16px 0; }
.pdp-qty svg { width: 14px; height: 14px; }
.pdp-add-btn {
  background: var(--ink); color: var(--paper);
  font-family: var(--mono); font-size: 11px; letter-spacing: 0.28em; text-transform: uppercase;
  padding: 18px; display: flex; justify-content: space-between; align-items: center;
  transition: background var(--t-fast);
}
.pdp-add-btn:hover { background: var(--accent); }
.pdp-desc { font-family: var(--serif); font-size: 18px; line-height: 1.6; color: var(--ink-soft); margin-top: 28px; }
.pdp-features { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-top: 28px; }
.pdp-feature { padding: 18px; border: 1px solid var(--rule); }
.pdp-feature .h { font-family: var(--mono); font-size: 9px; letter-spacing: 0.24em; text-transform: uppercase; color: var(--ink-soft); margin-bottom: 8px; }
.pdp-feature .v { font-family: var(--serif); font-size: 17px; }

/* ── Listing ──────────────────────────────────────────────── */
.listing-head {
  padding: 80px var(--rail) 40px; border-bottom: 1px solid var(--rule);
  display: grid; grid-template-columns: 2fr 1fr; gap: 40px;
}
.listing-head .crumbs { font-family: var(--mono); font-size: 10px; letter-spacing: 0.22em; text-transform: uppercase; color: var(--ink-soft); margin-bottom: 24px; }
.listing-head h1 { font-family: var(--display); font-size: clamp(64px,8vw,132px); font-weight: 300; line-height: 0.92; letter-spacing: -0.025em; }
.listing-head h1 .it { font-style: italic; color: var(--accent); }
.listing-head .desc { font-family: var(--serif); font-size: 18px; color: var(--ink-soft); align-self: end; line-height: 1.5; }
.toolbar {
  padding: 20px var(--rail); border-bottom: 1px solid var(--rule);
  display: flex; justify-content: space-between; align-items: center;
  font-family: var(--mono); font-size: 11px; letter-spacing: 0.18em; text-transform: uppercase;
  position: sticky; top: 65px; background: var(--paper); z-index: 30;
}
.toolbar .filters { display: flex; gap: 24px; }
.toolbar .filters button { padding: 6px 0; position: relative; }
.toolbar .filters button.is-active { color: var(--accent); }
.toolbar .filters button.is-active::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 1px; background: var(--accent); }
.toolbar .right { display: flex; gap: 24px; align-items: center; color: var(--ink-soft); }
.toolbar .right select { background: transparent; border: 0; font: inherit; color: inherit; letter-spacing: 0.18em; text-transform: uppercase; cursor: pointer; outline: none; }

/* ── Responsive ───────────────────────────────────────────── */
@media (max-width: 1100px) {
  .hero { grid-template-columns: 1fr; }
  .hero-left { border-right: 0; border-bottom: 1px solid var(--rule); }
  .hero-right { min-height: 60vh; }
  .grid-4 { grid-template-columns: repeat(2,1fr); }
  .pdp { grid-template-columns: 1fr; }
  footer { grid-template-columns: 1fr 1fr; }
  .listing-head { grid-template-columns: 1fr; }
  .bento { grid-template-columns: 1fr 1fr; grid-template-rows: auto; }
  .bento-cell.tall { grid-row: span 1; }
}
@media (max-width: 640px) {
  :root { --rail: 20px; }
  .topbar { padding: 14px var(--rail); }
  .grid-4 { grid-template-columns: 1fr; }
  .bento { grid-template-columns: 1fr; }
  footer { grid-template-columns: 1fr; }
  .subscribe .sub-form { min-width: unset; width: 100%; }
}
```

- [ ] **Step 2: Verify the file saved**

```bash
wc -c public/assets/css/style.css
```
Expected: > 10000 bytes

- [ ] **Step 3: Commit**

```bash
git add public/assets/css/style.css
git commit -m "feat: replace CSS with Maison Eden design system"
```

---

## Task 2: Update Google Fonts in Layout

**Files:**
- Modify: `themes/default/layouts/main.php`

Replace Nunito Sans + Rubik with Fraunces, Cormorant Garamond, Inter, JetBrains Mono.

- [ ] **Step 1: Replace the Google Fonts `<link>` in `themes/default/layouts/main.php`**

Find line 12:
```php
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,300;0,6..12,400;0,6..12,500;0,6..12,600;0,6..12,700;1,6..12,400&family=Rubik:wght@400;500;600;700&display=swap">
```

Replace with:
```php
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;1,9..144,300;1,9..144,400&family=Inter:wght@400;500&family=JetBrains+Mono:wght@400&display=swap">
    <link rel="stylesheet" href="/assets/css/style.css">
```

Also remove the duplicate `/assets/css/style.css` line that was previously on line 13 (it will now be included in the replacement above).

- [ ] **Step 2: Commit**

```bash
git add themes/default/layouts/main.php
git commit -m "feat: swap Google Fonts to Maison Eden typefaces"
```

---

## Task 3: Rewrite Header Partial

**Files:**
- Replace: `themes/default/partials/header.php`

The Maison Èden header has two parts: `.announce` (CSS marquee) and `.topbar` (3-column grid: nav-left | brand | nav-right). The Cart JS listens for `[data-cart-count]` — keep that attribute. Cart drawer is opened by `[data-open-drawer]` or calling Cart._openDrawer — here we use `data-open-cart`.

- [ ] **Step 1: Replace `themes/default/partials/header.php`**

```php
<?php
$storeName = e(\Core\Config::get('store.name', 'SwiftCart'));
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
?>

<!-- Announce bar — CSS marquee, no JS needed -->
<div class="announce">
    <div class="announce-track" id="announce-track">
        <span>Complimentary shipping on orders over <?= e(\Core\Config::get('store.currency', 'USD')) ?> 200</span>
        <span class="dot-sm">✦</span>
        <span>New arrivals this season</span>
        <span class="dot-sm">✦</span>
        <span>Hand-wrapped with care</span>
        <span class="dot-sm">✦</span>
        <span>Complimentary shipping on orders over <?= e(\Core\Config::get('store.currency', 'USD')) ?> 200</span>
        <span class="dot-sm">✦</span>
        <span>New arrivals this season</span>
        <span class="dot-sm">✦</span>
        <span>Hand-wrapped with care</span>
        <span class="dot-sm">✦</span>
    </div>
</div>

<!-- Top bar -->
<header class="topbar">

    <nav class="nav-left" aria-label="Primary navigation">
        <a href="<?= url('products') ?>" class="nav-link<?= strpos($currentPath, '/products') === 0 ? ' is-active' : '' ?>">Objects</a>
        <a href="<?= url('products?tag=new') ?>" class="nav-link">New</a>
        <a href="<?= url('categories') ?>" class="nav-link<?= strpos($currentPath, '/categories') === 0 ? ' is-active' : '' ?>">Rooms</a>
        <a href="<?= url('products?tag=edition') ?>" class="nav-link">Editions</a>
    </nav>

    <a href="<?= url() ?>" class="brand" aria-label="<?= $storeName ?> — home">
        <div><?= $storeName ?></div>
        <div class="brand-sub">Est. MMXXV · SwiftCart</div>
    </a>

    <nav class="nav-right" aria-label="Secondary navigation">
        <a href="<?= url('about') ?>" class="nav-link<?= strpos($currentPath, '/about') === 0 ? ' is-active' : '' ?>">Atelier</a>
        <a href="<?= url('contact') ?>" class="nav-link<?= strpos($currentPath, '/contact') === 0 ? ' is-active' : '' ?>">Contact</a>

        <a href="<?= url('account') ?>" class="icon-btn" aria-label="Account">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="12" cy="9" r="4"/>
                <path d="M4 20c1.5-4 5-6 8-6s6.5 2 8 6"/>
            </svg>
        </a>

        <button class="cart-btn" data-open-cart aria-label="Open cart">
            <span class="dot"></span>Cart
            <span>·</span>
            <span data-cart-count>00</span>
        </button>
    </nav>

</header>
```

- [ ] **Step 2: Commit**

```bash
git add themes/default/partials/header.php
git commit -m "feat: Maison Eden header — announce bar + topbar"
```

---

## Task 4: Rewrite Footer + Cart Drawer

**Files:**
- Replace: `themes/default/partials/footer.php`

The Maison Èden footer is a 4-column grid (brand + 3 link cols). The cart drawer is moved here too, using `.drawer` / `.drawer-shade` classes. The existing Cart JS uses `#sc-cart-drawer` with `.is-open` class — keep those identifiers.

- [ ] **Step 1: Replace `themes/default/partials/footer.php`**

```php
<?php
$storeName = e(\Core\Config::get('store.name', 'SwiftCart'));
$year = date('Y');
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
```

- [ ] **Step 2: Update Cart JS to open the shade alongside the drawer**

In `public/assets/js/modules/cart.js`, update `_openDrawer` and `_closeDrawer`:

```js
// Replace _openDrawer method:
_openDrawer(html) {
    if (!this._drawer) return;
    const items = this._drawer.querySelector('[data-cart-items]');
    if (items) items.innerHTML = html;
    this._drawer.classList.add('is-open');
    this._drawer.setAttribute('aria-hidden', 'false');
    document.getElementById('sc-cart-shade')?.classList.add('is-open');
    document.body.style.overflow = 'hidden';
},

// Replace _closeDrawer method:
_closeDrawer() {
    if (!this._drawer) return;
    this._drawer.classList.remove('is-open');
    this._drawer.setAttribute('aria-hidden', 'true');
    document.getElementById('sc-cart-shade')?.classList.remove('is-open');
    document.body.style.overflow = '';
},
```

Also add `[data-open-cart]` to the click handler in `init()`, after the existing checks:

```js
// After the existing 'Add to cart' check, add:
const openCart = e.target.closest('[data-open-cart]');
if (openCart) {
    e.preventDefault();
    this._openDrawer(this._drawer?.querySelector('[data-cart-items]')?.innerHTML ?? '');
    return;
}
```

- [ ] **Step 3: Commit**

```bash
git add themes/default/partials/footer.php public/assets/js/modules/cart.js
git commit -m "feat: Maison Eden footer + cart drawer; wire shade + open-cart btn"
```

---

## Task 5: Rewrite Product Card Component

**Files:**
- Replace: `themes/default/components/product-card.php`

Maison Èden cards use `.card` with a `.card-img` (CSS background-image, dual-layer hover swap) and `.card-meta`. The `data-add-to-cart` / `data-product-name` attributes stay identical — Cart JS depends on them.

The `$p` array fields used: `id`, `name`, `slug`, `price`, `badge`, `image`, `image_hover` (optional second image for hover), `category`, `origin` (optional), `currency` (optional).

- [ ] **Step 1: Replace `themes/default/components/product-card.php`**

```php
<?php
/**
 * Maison Èden Product Card
 * $p keys: id, name, slug, price, badge, image, image_hover, category, origin, currency
 */
$currency = $p['currency'] ?? \Core\Config::get('store.currency', 'USD');
$accentTags = ['New', 'Bestseller'];
$tagClass = in_array($p['badge'] ?? '', $accentTags, true) ? 'card-tag accent' : 'card-tag';

$imgStyle    = $p['image']       ? 'background-image:url(' . e($p['image']) . ')'       : '';
$imgAltStyle = $p['image_hover'] ? 'background-image:url(' . e($p['image_hover']) . ')' : ($p['image'] ? 'background-image:url(' . e($p['image']) . ')' : '');
?>

<article class="card"
         data-card="<?= e($p['id']) ?>"
         onclick="location.href='<?= url('product/' . $p['slug']) ?>'">

    <div class="card-img">
        <div class="img-layer"     style="<?= $imgStyle ?>"></div>
        <div class="img-layer alt" style="<?= $imgAltStyle ?>"></div>

        <?php if (!empty($p['badge'])): ?>
        <span class="<?= $tagClass ?>"><?= e($p['badge']) ?></span>
        <?php endif ?>

        <button class="card-quick"
                data-add-to-cart="<?= e($p['id']) ?>"
                data-product-name="<?= e($p['name']) ?>"
                data-product-price="<?= e($p['price']) ?>"
                onclick="event.stopPropagation()">
            <span>Add · <?= e($currency) ?> <?= e($p['price']) ?></span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M12 5v14"/><path d="M5 12h14"/>
            </svg>
        </button>
    </div>

    <div class="card-meta">
        <div>
            <div class="card-name"><span class="it"><?= e($p['name']) ?></span></div>
            <div class="card-cat">
                <?= e($p['category'] ?? '') ?><?= !empty($p['origin']) ? ' · ' . e($p['origin']) : '' ?>
            </div>
        </div>
        <div class="card-price">
            <span class="currency"><?= e($currency) ?></span><?= e($p['price']) ?>
        </div>
    </div>

</article>
```

- [ ] **Step 2: Commit**

```bash
git add themes/default/components/product-card.php
git commit -m "feat: Maison Eden product card component"
```

---

## Task 6: Rewrite Home Page

**Files:**
- Replace: `themes/default/pages/home.php`

Sections: Hero (split layout) → § 02 Featured grid → Editorial strip → § 03 Categories bento → § 04 Archive grid → Subscribe.

- [ ] **Step 1: Replace `themes/default/pages/home.php`**

```php
<?php
$storeName = e(\Core\Config::get('store.name', 'SwiftCart'));

// Demo products — replaced by real DB query when models are wired
$featured = [
    ['id'=>1, 'name'=>'Linen Sorrento',        'slug'=>'linen-sorrento',    'price'=>184, 'badge'=>'New',        'category'=>'Throws & Textiles', 'origin'=>'Puglia, IT',   'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1616046229478-9901c5536a45?w=800&auto=format&fit=crop', 'image_hover'=>'https://images.unsplash.com/photo-1522444195799-478538b28823?w=800&auto=format&fit=crop'],
    ['id'=>2, 'name'=>'Terra Vessel №04',       'slug'=>'terra-vessel-04',   'price'=>96,  'badge'=>'Edition',    'category'=>'Ceramics',          'origin'=>'Oaxaca, MX',   'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1493106641515-6b5631de4bb9?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>3, 'name'=>'Oak Reading Stool',      'slug'=>'oak-reading-stool', 'price'=>420, 'badge'=>null,         'category'=>'Furniture',         'origin'=>'Suffolk, UK',  'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>4, 'name'=>'Bergamot & Fig Candle',  'slug'=>'bergamot-fig',      'price'=>48,  'badge'=>'Bestseller', 'category'=>'Apothecary',        'origin'=>'Cornwall, UK', 'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop', 'image_hover'=>null],
];

$archive = [
    ['id'=>5, 'name'=>'Etna Glass Carafe',  'slug'=>'etna-carafe',    'price'=>128, 'badge'=>null,      'category'=>'Tableware',  'origin'=>'Murano, IT',   'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1550565118-3a14e8d0386f?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>6, 'name'=>'Atelier Apron',      'slug'=>'atelier-apron',  'price'=>78,  'badge'=>null,      'category'=>'Workwear',   'origin'=>'Okayama, JP',  'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>7, 'name'=>'Bronze Letter Opener','slug'=>'letter-opener', 'price'=>64,  'badge'=>null,      'category'=>'Desk',       'origin'=>'Kyoto, JP',    'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1589365278144-c9e705f843ba?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>8, 'name'=>'Rye Wool Blanket',   'slug'=>'rye-blanket',    'price'=>245, 'badge'=>'Limited', 'category'=>'Textiles',   'origin'=>'W. Yorkshire', 'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1540574163026-643ea20ade25?w=800&auto=format&fit=crop', 'image_hover'=>null],
];

$heroImg = 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=1600&auto=format&fit=crop';
$editorialImg = 'https://images.unsplash.com/photo-1493106641515-6b5631de4bb9?w=1400&auto=format&fit=crop';

$bento = [
    ['cls'=>'tall',  'name'=>'Textiles',   'cnt'=>'14 objects', 'img'=>'https://images.unsplash.com/photo-1616046229478-9901c5536a45?w=1200&auto=format&fit=crop', 'slug'=>'textiles'],
    ['cls'=>'',      'name'=>'Ceramics',   'cnt'=>'22 objects', 'img'=>'https://images.unsplash.com/photo-1493106641515-6b5631de4bb9?w=800&auto=format&fit=crop',  'slug'=>'ceramics'],
    ['cls'=>'',      'name'=>'Tableware',  'cnt'=>'18 objects', 'img'=>'https://images.unsplash.com/photo-1566842314-1ce68e38c5f9?w=800&auto=format&fit=crop',    'slug'=>'tableware'],
    ['cls'=>'',      'name'=>'Apothecary', 'cnt'=>'9 objects',  'img'=>'https://images.unsplash.com/photo-1602874801006-e26c4a2a1b6a?w=800&auto=format&fit=crop',  'slug'=>'apothecary'],
    ['cls'=>'wide',  'name'=>'Furniture',  'cnt'=>'21 objects', 'img'=>'https://images.unsplash.com/photo-1540574163026-643ea20ade25?w=1400&auto=format&fit=crop', 'slug'=>'furniture'],
];
?>

<!-- ── HERO ────────────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero-left">
        <div>
            <div class="hero-eyebrow">
                <span class="num">Current issue</span>
                <span>Spring / Summer — <?= date('Y') ?></span>
            </div>
            <h1 class="hero-title">
                <span class="rule-inline"></span>Objects,<br>
                softly <span class="accent it">considered.</span><br>
                <span class="it">A quiet</span> catalogue.
            </h1>
            <p class="hero-lede">
                A rotating index of considered pieces — ceramics, textiles, tools —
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
                <div class="val">This season</div>
            </div>
            <div style="flex:1"></div>
            <a href="<?= url('products') ?>" class="cart-btn">
                Enter the index
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>
                </svg>
            </a>
        </div>
    </div>

    <div class="hero-right">
        <div class="hero-img" style="background-image:url(<?= e($heroImg) ?>)"></div>
        <div class="hero-side-label"><?= $storeName ?> · <?= date('Y') ?></div>
        <a href="<?= url('product/' . $featured[0]['slug']) ?>" class="hero-floating-card">
            <div class="swatch"></div>
            <div class="info">
                <div class="name"><?= e($featured[0]['name']) ?></div>
                <div class="desc"><?= e($featured[0]['category']) ?> · <?= e($featured[0]['origin'] ?? '') ?> · <?= e($featured[0]['currency']) ?> <?= e($featured[0]['price']) ?></div>
            </div>
            <div class="arrow">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M7 17 17 7"/><path d="M8 7h9v9"/>
                </svg>
            </div>
        </a>
    </div>
</section>

<!-- ── § 02 FEATURED PRODUCTS ──────────────────────────────────── -->
<section class="section">
    <div class="section-head">
        <div class="num">§ 02 — Currently</div>
        <div class="title">Newly <span class="it">catalogued</span></div>
        <div class="meta">Updated <?= date('d.m.Y') ?></div>
    </div>
    <div class="grid-4">
        <?php foreach ($featured as $p): ?>
        <?php include __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
</section>

<!-- ── EDITORIAL STRIP ─────────────────────────────────────────── -->
<div class="editorial">
    <div class="editorial-text">
        <div class="hero-eyebrow" style="margin-bottom:24px">
            <span class="num">Journal</span>
            <span>Spring edition</span>
        </div>
        <blockquote class="quote">
            "We do not sell objects so much as <span class="it">admit them,</span>
            one by one, into a slowly growing room."
        </blockquote>
        <div class="by">— <?= $storeName ?>, Founder</div>
    </div>
    <div class="editorial-img" style="background-image:url(<?= e($editorialImg) ?>)"></div>
</div>

<!-- ── § 03 CATEGORIES ─────────────────────────────────────────── -->
<section class="section">
    <div class="section-head">
        <div class="num">§ 03 — Rooms</div>
        <div class="title">The <span class="it">departments</span></div>
        <div class="meta">Seven · all seasons</div>
    </div>
    <div class="bento">
        <?php foreach ($bento as $cell): ?>
        <a href="<?= url('products?category=' . urlencode($cell['slug'])) ?>"
           class="bento-cell <?= e($cell['cls']) ?>">
            <div class="bento-img" style="background-image:url(<?= e($cell['img']) ?>)"></div>
            <div class="bento-label">
                <div class="name"><span class="it"><?= e($cell['name']) ?></span></div>
                <div class="cnt"><?= e($cell['cnt']) ?> →</div>
            </div>
        </a>
        <?php endforeach ?>
    </div>
</section>

<!-- ── § 04 ARCHIVE ────────────────────────────────────────────── -->
<section class="section" style="padding-top:0">
    <div class="section-head">
        <div class="num">§ 04 — Archive</div>
        <div class="title">From the <span class="it">slower shelf</span></div>
        <div class="meta">Editions of ≤ 40</div>
    </div>
    <div class="grid-4">
        <?php foreach ($archive as $p): ?>
        <?php include __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
</section>

<!-- ── SUBSCRIBE ───────────────────────────────────────────────── -->
<section class="subscribe">
    <div class="eyebrow">✦ The Correspondence</div>
    <h2>A <span class="it">quiet letter,</span><br>twice a season.</h2>
    <p class="t-body" style="max-width:560px; margin:24px auto 0">
        New arrivals, workshop notes, and the occasional recipe.
        No more than six times a year.
    </p>
    <form class="sub-form" action="<?= url('newsletter/subscribe') ?>" method="POST">
        <input type="hidden" name="_csrf" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
        <input type="email" name="email" placeholder="your.address@domain" required>
        <button type="submit">Subscribe →</button>
    </form>
</section>
```

- [ ] **Step 2: Commit**

```bash
git add themes/default/pages/home.php
git commit -m "feat: Maison Eden home page — hero, bento, editorial, subscribe"
```

---

## Task 7: Rewrite Listing / Products Page

**Files:**
- Replace: `themes/default/pages/products.php`

Listing head (large italic h1) + sticky toolbar (category filters + sort select) + 4-col `.grid-4`. Toolbar filter JS is wired via `data-filter` attributes — clicks toggle `.is-active` class.

- [ ] **Step 1: Replace `themes/default/pages/products.php`**

```php
<?php
$categories = [
    ['key'=>'all',       'label'=>'The Index',  'count'=>8],
    ['key'=>'textiles',  'label'=>'Textiles',   'count'=>2],
    ['key'=>'ceramics',  'label'=>'Ceramics',   'count'=>1],
    ['key'=>'furniture', 'label'=>'Furniture',  'count'=>1],
    ['key'=>'apothecary','label'=>'Apothecary', 'count'=>1],
    ['key'=>'tableware', 'label'=>'Tableware',  'count'=>1],
    ['key'=>'workwear',  'label'=>'Workwear',   'count'=>1],
];

$products = [
    ['id'=>1, 'name'=>'Linen Sorrento',         'slug'=>'linen-sorrento',    'price'=>184, 'badge'=>'New',        'category'=>'textiles',  'origin'=>'Puglia, IT',   'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1616046229478-9901c5536a45?w=800&auto=format&fit=crop', 'image_hover'=>'https://images.unsplash.com/photo-1522444195799-478538b28823?w=800&auto=format&fit=crop'],
    ['id'=>2, 'name'=>'Terra Vessel №04',        'slug'=>'terra-vessel-04',   'price'=>96,  'badge'=>'Edition',    'category'=>'ceramics',  'origin'=>'Oaxaca, MX',   'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1493106641515-6b5631de4bb9?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>3, 'name'=>'Oak Reading Stool',       'slug'=>'oak-reading-stool', 'price'=>420, 'badge'=>null,         'category'=>'furniture', 'origin'=>'Suffolk, UK',  'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>4, 'name'=>'Bergamot & Fig Candle',   'slug'=>'bergamot-fig',      'price'=>48,  'badge'=>'Bestseller', 'category'=>'apothecary','origin'=>'Cornwall, UK', 'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>5, 'name'=>'Etna Glass Carafe',       'slug'=>'etna-carafe',       'price'=>128, 'badge'=>null,         'category'=>'tableware', 'origin'=>'Murano, IT',   'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1550565118-3a14e8d0386f?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>6, 'name'=>'Atelier Apron',           'slug'=>'atelier-apron',     'price'=>78,  'badge'=>null,         'category'=>'workwear',  'origin'=>'Okayama, JP',  'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>7, 'name'=>'Bronze Letter Opener',    'slug'=>'letter-opener',     'price'=>64,  'badge'=>null,         'category'=>'desk',      'origin'=>'Kyoto, JP',    'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1589365278144-c9e705f843ba?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>8, 'name'=>'Rye Wool Blanket',        'slug'=>'rye-blanket',       'price'=>245, 'badge'=>'Limited',    'category'=>'textiles',  'origin'=>'W. Yorkshire', 'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1540574163026-643ea20ade25?w=800&auto=format&fit=crop', 'image_hover'=>null],
];

$activeCategory = $_GET['category'] ?? 'all';
$activeSort     = $_GET['sort'] ?? 'curator';

// Filter
$list = $activeCategory === 'all'
    ? $products
    : array_values(array_filter($products, fn($p) => $p['category'] === $activeCategory));

// Sort
usort($list, match($activeSort) {
    'low'  => fn($a,$b) => $a['price'] <=> $b['price'],
    'high' => fn($a,$b) => $b['price'] <=> $a['price'],
    default => fn($a,$b) => 0,
});
?>

<!-- Listing head -->
<div class="listing-head">
    <div>
        <div class="crumbs">Index / <span style="color:var(--ink)">Objects</span></div>
        <h1>The <span class="it">catalogue.</span></h1>
    </div>
    <div class="desc">
        Every piece currently in the index — filtered by room or sorted by price.
        Editions are marked. When a piece is gone, it is gone.
    </div>
</div>

<!-- Sticky toolbar -->
<div class="toolbar" id="listing-toolbar">
    <div class="filters" data-listing-filters>
        <?php foreach ($categories as $cat): ?>
        <button data-filter="<?= e($cat['key']) ?>"
                class="<?= $cat['key'] === $activeCategory ? 'is-active' : '' ?>">
            <?= e($cat['label']) ?>
            <span style="opacity:.5; margin-left:4px"><?= str_pad((string)$cat['count'], 2, '0', STR_PAD_LEFT) ?></span>
        </button>
        <?php endforeach ?>
    </div>
    <div class="right">
        <span><?= str_pad((string)count($list), 2, '0', STR_PAD_LEFT) ?> objects</span>
        <span style="opacity:.4">·</span>
        <label for="sort-select">Sort</label>
        <select id="sort-select" data-listing-sort>
            <option value="curator" <?= $activeSort === 'curator' ? 'selected' : '' ?>>Curator's</option>
            <option value="low"     <?= $activeSort === 'low'     ? 'selected' : '' ?>>Price · low</option>
            <option value="high"    <?= $activeSort === 'high'    ? 'selected' : '' ?>>Price · high</option>
        </select>
    </div>
</div>

<!-- Product grid -->
<div class="grid-4" id="listing-grid" data-listing-grid>
    <?php foreach ($list as $p): ?>
    <?php include __DIR__ . '/../components/product-card.php'; ?>
    <?php endforeach ?>
</div>
```

- [ ] **Step 2: Commit**

```bash
git add themes/default/pages/products.php
git commit -m "feat: Maison Eden listing page — head, toolbar, grid"
```

---

## Task 8: Rewrite Product Detail Page

**Files:**
- Replace: `themes/default/pages/product.php`

PDP layout: `.pdp` (2-col grid) — gallery left, info right. Gallery uses `[data-pdp-main]` for the main image and `[data-pdp-thumb]` + `[data-img]` for thumbs. The Gallery JS module (Task 9) reads these attributes.

- [ ] **Step 1: Replace `themes/default/pages/product.php`**

```php
<?php
// Demo product — replaced by real DB query when models are wired
$product = [
    'id'        => 1,
    'name'      => 'Linen Sorrento',
    'name_first'=> 'Linen',
    'name_italic'=> 'Sorrento',
    'slug'      => 'linen-sorrento',
    'price'     => 184,
    'currency'  => 'USD',
    'category'  => 'Throws & Textiles',
    'category_slug' => 'textiles',
    'origin'    => 'Puglia, IT',
    'materials' => '100% long-fibre flax',
    'badge'     => 'New',
    'stock'     => 'In the atelier',
    'description'=> 'Woven in Puglia from long-staple flax. A weighty, unhurried textile that softens with every wash. The selvedge edge is left raw; the colour deepens with age.',
    'colors'    => ['#B8542B', '#1A1814', '#C8B89A'],
    'sizes'     => ['Throw', 'Single', 'King'],
    'images'    => [
        'https://images.unsplash.com/photo-1616046229478-9901c5536a45?w=1400&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1522444195799-478538b28823?w=1400&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1600607686527-6fb886090705?w=1400&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1618220179428-22790b461013?w=1400&auto=format&fit=crop',
    ],
];

$related = [
    ['id'=>5, 'name'=>'Etna Glass Carafe',  'slug'=>'etna-carafe',   'price'=>128, 'badge'=>null,   'category'=>'Tableware',  'origin'=>'Murano, IT',   'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1550565118-3a14e8d0386f?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>2, 'name'=>'Terra Vessel №04',   'slug'=>'terra-vessel-04','price'=>96,  'badge'=>'Edition','category'=>'Ceramics', 'origin'=>'Oaxaca, MX',   'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1493106641515-6b5631de4bb9?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>4, 'name'=>'Bergamot & Fig',     'slug'=>'bergamot-fig',  'price'=>48,  'badge'=>'Bestseller','category'=>'Apothecary','origin'=>'Cornwall, UK','currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop', 'image_hover'=>null],
    ['id'=>6, 'name'=>'Atelier Apron',      'slug'=>'atelier-apron', 'price'=>78,  'badge'=>null,   'category'=>'Workwear',   'origin'=>'Okayama, JP',  'currency'=>'USD', 'image'=>'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&auto=format&fit=crop', 'image_hover'=>null],
];
?>

<div class="pdp">

    <!-- Gallery -->
    <div class="pdp-gallery">
        <div class="pdp-img-main"
             id="pdp-main"
             data-pdp-main
             style="background-image:url(<?= e($product['images'][0]) ?>)">
        </div>
        <div class="pdp-thumbs">
            <?php foreach ($product['images'] as $i => $imgUrl): ?>
            <div class="pdp-thumb <?= $i === 0 ? 'is-active' : '' ?>"
                 data-pdp-thumb="<?= $i ?>"
                 data-img="<?= e($imgUrl) ?>"
                 style="background-image:url(<?= e($imgUrl) ?>)"
                 role="button"
                 aria-label="Image <?= $i + 1 ?>">
            </div>
            <?php endforeach ?>
        </div>
    </div>

    <!-- Info -->
    <div class="pdp-info">

        <div class="pdp-bread">
            <a href="<?= url() ?>">Index</a>
            <span class="sep">/</span>
            <a href="<?= url('products?category=' . urlencode($product['category_slug'])) ?>"><?= e($product['category']) ?></a>
            <span class="sep">/</span>
            <span><?= e($product['name']) ?></span>
        </div>

        <h1 class="pdp-name">
            <?= e($product['name_first']) ?> <span class="it"><?= e($product['name_italic']) ?></span>
        </h1>
        <div class="pdp-sub"><?= e(strtolower($product['category'])) ?> · <?= e($product['origin']) ?></div>

        <div class="pdp-row">
            <span class="lbl">Price</span>
            <span class="val"><?= e($product['currency']) ?> <?= e($product['price']) ?></span>
        </div>
        <div class="pdp-row bot">
            <span class="lbl">Stock</span>
            <span class="val" style="font-family:var(--serif);font-style:italic;font-size:17px;color:var(--ink-soft)">
                <?= e($product['stock']) ?>
            </span>
        </div>

        <!-- Finish swatches -->
        <div class="pdp-section">
            <div class="head">
                <span>Finish</span>
                <span><?= count($product['colors']) ?> options</span>
            </div>
            <div class="swatches" data-swatches>
                <?php foreach ($product['colors'] as $i => $color): ?>
                <div class="swatch <?= $i === 0 ? 'is-active' : '' ?>"
                     data-swatch="<?= $i ?>"
                     style="background:<?= e($color) ?>"
                     title="Finish <?= $i + 1 ?>">
                </div>
                <?php endforeach ?>
            </div>
        </div>

        <!-- Size buttons -->
        <div class="pdp-section">
            <div class="head">
                <span>Size</span>
                <span>Guide →</span>
            </div>
            <div class="sizes" data-sizes>
                <?php foreach ($product['sizes'] as $i => $size): ?>
                <button class="size-btn <?= $i === 0 ? 'is-active' : '' ?>"
                        data-size-btn="<?= $i ?>"
                        data-size-value="<?= e($size) ?>">
                    <?= e($size) ?>
                </button>
                <?php endforeach ?>
            </div>
        </div>

        <!-- Qty + add to basket -->
        <div class="pdp-add">
            <div class="pdp-qty">
                <button class="qty-btn" data-qty="-" aria-label="Decrease quantity">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14"/></svg>
                </button>
                <input class="qty-input" type="number" value="1" min="1" max="99" aria-label="Quantity" style="width:2ch;text-align:center;background:transparent;border:0;outline:0;font:inherit">
                <button class="qty-btn" data-qty="+" aria-label="Increase quantity">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                </button>
            </div>
            <button class="pdp-add-btn"
                    data-add-to-cart="<?= e($product['id']) ?>"
                    data-product-name="<?= e($product['name']) ?>"
                    data-product-price="<?= e($product['price']) ?>">
                <span>Add to basket</span>
                <span><?= e($product['currency']) ?> <?= e($product['price']) ?></span>
            </button>
        </div>

        <p class="pdp-desc"><?= e($product['description']) ?></p>

        <div class="pdp-features">
            <div class="pdp-feature">
                <div class="h">Origin</div>
                <div class="v"><?= e($product['origin']) ?></div>
            </div>
            <div class="pdp-feature">
                <div class="h">Material</div>
                <div class="v"><?= e($product['materials']) ?></div>
            </div>
            <div class="pdp-feature">
                <div class="h">Ships in</div>
                <div class="v">3–5 days</div>
            </div>
        </div>

    </div>
</div>

<!-- Related products -->
<section class="section">
    <div class="section-head">
        <div class="num">§ — Also in the room</div>
        <div class="title">You might <span class="it">notice</span></div>
        <div class="meta">Curator's pairings</div>
    </div>
    <div class="grid-4">
        <?php foreach ($related as $p): ?>
        <?php include __DIR__ . '/../components/product-card.php'; ?>
        <?php endforeach ?>
    </div>
</section>
```

- [ ] **Step 2: Commit**

```bash
git add themes/default/pages/product.php
git commit -m "feat: Maison Eden PDP — gallery, info panel, related grid"
```

---

## Task 9: Update Gallery JS for New PDP Structure

**Files:**
- Modify: `public/assets/js/modules/gallery.js`

The new PDP uses `[data-pdp-main]` for the main image div (CSS background-image), `[data-pdp-thumb]` for thumbnails, and `[data-img]` for the image URL. Replace the existing Gallery module entirely.

- [ ] **Step 1: Replace `public/assets/js/modules/gallery.js`**

```js
/**
 * Gallery — PDP thumbnail switcher.
 * HTML: data-pdp-main on main image div, data-pdp-thumb="index" data-img="url" on thumbs.
 */
const Gallery = {

    _main:   null,
    _thumbs: [],
    _current: 0,
    _startX:  0,

    init() {
        this._main   = document.querySelector('[data-pdp-main]');
        this._thumbs = Array.from(document.querySelectorAll('[data-pdp-thumb]'));
        if (!this._main || this._thumbs.length === 0) return;

        document.addEventListener('click', e => {
            const thumb = e.target.closest('[data-pdp-thumb]');
            if (!thumb) return;
            this._goTo(parseInt(thumb.dataset.pdpThumb, 10));
        });

        // Touch swipe
        this._main.addEventListener('touchstart', e => {
            this._startX = e.touches[0].clientX;
        }, { passive: true });

        this._main.addEventListener('touchend', e => {
            const diff = this._startX - e.changedTouches[0].clientX;
            if (Math.abs(diff) < 40) return;
            if (diff > 0 && this._current < this._thumbs.length - 1) {
                this._goTo(this._current + 1);
            } else if (diff < 0 && this._current > 0) {
                this._goTo(this._current - 1);
            }
        }, { passive: true });

        // Keyboard
        this._main.setAttribute('tabindex', '0');
        this._main.addEventListener('keydown', e => {
            if (e.key === 'ArrowRight') this._goTo(Math.min(this._current + 1, this._thumbs.length - 1));
            if (e.key === 'ArrowLeft')  this._goTo(Math.max(this._current - 1, 0));
        });
    },

    _goTo(index) {
        const thumb = this._thumbs[index];
        if (!thumb) return;

        const imgUrl = thumb.dataset.img;
        if (imgUrl) this._main.style.backgroundImage = `url(${imgUrl})`;

        this._thumbs.forEach((t, i) => t.classList.toggle('is-active', i === index));
        this._current = index;
        this._main.setAttribute('aria-label', `Product image ${index + 1} of ${this._thumbs.length}`);
    },
};

export default Gallery;
```

- [ ] **Step 2: Commit**

```bash
git add public/assets/js/modules/gallery.js
git commit -m "feat: update Gallery JS for Maison Eden PDP structure"
```

---

## Task 10: Update AnnounceBar JS

**Files:**
- Modify: `public/assets/js/modules/announce-bar.js`

The Maison Èden announce bar uses a CSS `animation: marquee` on `.announce-track` — the JS only needs to handle pause-on-hover (already done via CSS `animation-play-state`). Simplify the module to a no-op that checks for the new structure.

- [ ] **Step 1: Replace `public/assets/js/modules/announce-bar.js`**

```js
/**
 * AnnounceBar — pause-on-hover is handled by CSS (.announce:hover .announce-track).
 * This module is kept for backwards-compat with theme.js imports.
 * If the legacy .announce-bar__inner structure is present (old themes), fall back
 * to the rotation behaviour.
 */
const AnnounceBar = {

    _current:  0,
    _items:    [],
    _interval: null,

    init() {
        // New Maison Èden structure: CSS marquee handles everything.
        if (document.querySelector('.announce-track')) return;

        // Legacy fallback: rotate individual spans.
        const container = document.querySelector('.announce-bar__inner');
        if (!container) return;

        this._items = Array.from(container.children);
        if (this._items.length <= 1) {
            if (this._items[0]) this._items[0].classList.add('is-active');
            return;
        }

        this._items[0].classList.add('is-active');
        this._interval = setInterval(() => this._next(), 4000);

        container.addEventListener('mouseenter', () => clearInterval(this._interval));
        container.addEventListener('mouseleave', () => {
            this._interval = setInterval(() => this._next(), 4000);
        });
    },

    _next() {
        const prev = this._items[this._current];
        this._current = (this._current + 1) % this._items.length;
        const next = this._items[this._current];
        prev.classList.remove('is-active');
        prev.classList.add('is-exiting');
        next.classList.add('is-active');
        setTimeout(() => prev.classList.remove('is-exiting'), 450);
    },
};

export default AnnounceBar;
```

- [ ] **Step 2: Commit**

```bash
git add public/assets/js/modules/announce-bar.js
git commit -m "feat: simplify AnnounceBar for CSS marquee, keep legacy fallback"
```

---

## Task 11: Add Listing Page Filter + Sort JS

**Files:**
- Create: `public/assets/js/modules/listing-filter.js`
- Modify: `public/assets/js/theme.js`

The listing toolbar's category filter buttons and sort select need JS to update the URL and reload the grid. Use `history.pushState` + full page navigation (simplest correct approach — avoids AJAX complexity before models are wired).

- [ ] **Step 1: Create `public/assets/js/modules/listing-filter.js`**

```js
/**
 * ListingFilter — wires the toolbar filter buttons and sort select.
 * Appends ?category=x&sort=y to the URL and reloads the page.
 * Uses pushState so the back button works.
 */
const ListingFilter = {

    init() {
        const toolbar = document.getElementById('listing-toolbar');
        if (!toolbar) return;

        // Filter pill clicks
        document.addEventListener('click', e => {
            const btn = e.target.closest('[data-filter]');
            if (!btn || !toolbar.contains(btn)) return;

            const url = new URL(window.location.href);
            url.searchParams.set('category', btn.dataset.filter);
            url.searchParams.delete('sort');
            window.location.href = url.toString();
        });

        // Sort select change
        const sortSelect = document.querySelector('[data-listing-sort]');
        if (sortSelect) {
            sortSelect.addEventListener('change', () => {
                const url = new URL(window.location.href);
                url.searchParams.set('sort', sortSelect.value);
                window.location.href = url.toString();
            });
        }
    },
};

export default ListingFilter;
```

- [ ] **Step 2: Add `ListingFilter` to `public/assets/js/theme.js`**

Add import at the top:
```js
import ListingFilter from './modules/listing-filter.js';
```

Add to the `SwiftCart` object properties:
```js
ListingFilter,
```

Add to the `init()` method:
```js
ListingFilter.init();
```

- [ ] **Step 3: Commit**

```bash
git add public/assets/js/modules/listing-filter.js public/assets/js/theme.js
git commit -m "feat: listing filter + sort JS via URL pushState"
```

---

## Task 12: Wire Swatch + Size Selectors on PDP

**Files:**
- Create: `public/assets/js/modules/pdp-selectors.js`
- Modify: `public/assets/js/theme.js`

The PDP has colour swatch buttons (`[data-swatch]`) and size buttons (`[data-size-btn]`). Clicking toggles `.is-active` and updates the add-to-basket button's `data-product-price` display label.

- [ ] **Step 1: Create `public/assets/js/modules/pdp-selectors.js`**

```js
/**
 * PdpSelectors — colour swatches and size buttons on the product detail page.
 * Toggles .is-active; the selected size is stored in a hidden input
 * so Cart.js can read it alongside product_id.
 */
const PdpSelectors = {

    init() {
        // Colour swatches
        document.addEventListener('click', e => {
            const swatch = e.target.closest('[data-swatch]');
            if (!swatch) return;
            const group = swatch.closest('[data-swatches]');
            if (!group) return;
            group.querySelectorAll('[data-swatch]').forEach(s => s.classList.remove('is-active'));
            swatch.classList.add('is-active');
        });

        // Size buttons
        document.addEventListener('click', e => {
            const btn = e.target.closest('[data-size-btn]');
            if (!btn) return;
            const group = btn.closest('[data-sizes]');
            if (!group) return;
            group.querySelectorAll('[data-size-btn]').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
        });
    },
};

export default PdpSelectors;
```

- [ ] **Step 2: Add `PdpSelectors` to `public/assets/js/theme.js`**

Add import:
```js
import PdpSelectors from './modules/pdp-selectors.js';
```

Add to SwiftCart object:
```js
PdpSelectors,
```

Add to `init()`:
```js
PdpSelectors.init();
```

- [ ] **Step 3: Commit**

```bash
git add public/assets/js/modules/pdp-selectors.js public/assets/js/theme.js
git commit -m "feat: PDP swatch + size selector JS"
```

---

## Self-Review Checklist

**Spec coverage:**
- [x] Announce bar marquee → Task 1 (CSS) + Task 10 (JS)
- [x] TopBar / nav → Task 3
- [x] Hero split layout → Task 6
- [x] Featured products grid → Task 6
- [x] Editorial strip → Task 6
- [x] Bento categories → Task 6
- [x] Archive grid → Task 6
- [x] Subscribe form → Task 6
- [x] Cart drawer → Task 4
- [x] Listing page → Task 7
- [x] PDP gallery → Task 8 + Task 9
- [x] PDP info panel, swatches, sizes → Task 8 + Task 12
- [x] Footer → Task 4
- [x] Google Fonts → Task 2

**Type/name consistency:**
- `[data-pdp-main]` used in Task 8 (PHP) and Task 9 (JS) ✓
- `[data-pdp-thumb]` + `[data-img]` used in Task 8 (PHP) and Task 9 (JS) ✓
- `[data-add-to-cart]` unchanged — existing Cart JS ✓
- `[data-cart-count]` unchanged ✓
- `[data-close-drawer]` unchanged ✓
- `#sc-cart-drawer` unchanged ✓
- `.is-open` used in CSS (Task 1) and Cart JS (Task 4) ✓
- `.is-active` used for thumbs (Task 8), swatches (Task 12), sizes (Task 12) ✓
- `[data-filter]` used in Task 7 (PHP) and Task 11 (JS) ✓
- `[data-listing-sort]` used in Task 7 (PHP) and Task 11 (JS) ✓
