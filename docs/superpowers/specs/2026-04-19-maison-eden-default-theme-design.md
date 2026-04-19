# Maison Èden — SwiftCart Default Theme

**Date:** 2026-04-19
**Source:** `Maison Eden - Default Template _Standalone_.html` (React SPA bundle)
**Goal:** Translate the design into SwiftCart's PHP + Vanilla JS theme system.

---

## Design System

| Token | Value |
|---|---|
| `--accent` | `#4F46E5` (indigo-600) |
| `--paper` | `#F7F7F5` (bone) |
| `--ink` | `#0E0F12` (graphite) |
| `--ink-soft` | `#6B6F76` (slate) |
| `--rule` | `#E4E4E1` |
| Display font | Fraunces (Google Fonts) — italic, weight 300–500 |
| Serif font | Cormorant Garamond (Google Fonts) — regular + italic |
| Mono font | JetBrains Mono (Google Fonts) |
| Sans font | Inter (Google Fonts) |

Dark mode: `data-mode="dark"` on `<html>` swaps `--paper`/`--ink`/`--rule`.

---

## Architecture

PHP renders complete HTML. JS enhances with interactivity. No React. No build step.

### File Map

```
themes/default/
├── assets/
│   └── css/
│       └── style.css          ← full Maison Èden CSS (28KB, already extracted)
├── layouts/
│   └── main.php               ← HTML shell: Google Fonts, CSRF meta, JS includes
├── partials/
│   ├── header.php             ← announce bar + sticky nav
│   ├── footer.php             ← footer grid + brand
│   └── cart-drawer.php        ← slide-in cart drawer (PHP-rendered shell)
├── components/
│   └── product-card.php       ← reusable product card with data-* attributes
└── pages/
    ├── home.php               ← hero + featured + editorial + bento + archive + subscribe
    ├── products.php           ← listing head + toolbar + product grid
    ├── product.php            ← PDP gallery + info panel + related products
    ├── cart.php               ← full cart page
    └── checkout.php           ← checkout steps

public/assets/js/
├── theme.js                   ← boots all modules on DOMContentLoaded
└── modules/
    ├── announce-bar.js        ← marquee scroll animation
    ├── cart.js                ← add/remove/qty, drawer open/close
    ├── gallery.js             ← PDP thumbnail → main image swap
    └── quantity.js            ← qty +/- controls
```

---

## Pages & Sections

### Home (`home.php`)
1. `Hero` — split layout: text left (title, lede, meta stats, CTA), image right (full bleed + floating card)
2. `FeaturedGrid` — `§ 02` section header + 4-col product grid
3. `EditorialStrip` — 2-col: quote left, full-bleed image right
4. `CategoriesSection` — `§ 03` + bento grid (5 cells: 1 tall, 3 normal, 1 wide)
5. `ArchiveGrid` — `§ 04` + 4-col product grid
6. `Subscribe` — centered newsletter form

### Listing (`products.php`)
1. Listing header — breadcrumb + large italic h1 + description
2. Toolbar (sticky) — category filter pills + sort select
3. 4-col product grid

### Product Detail (`product.php`)
1. Gallery — main image + 4 thumbs
2. Info panel — breadcrumb, name, price/stock rows, finish swatches, size buttons, qty + add-to-basket, description, feature specs (origin, material, ships in)
3. Related products — `§ Also in the room` + 4-col grid

### Cart Drawer (all pages)
- Slide-in from right, shade overlay
- Line items: image, name, category/size, qty controls, price, remove
- Footer: subtotal, shipping (free over 200), total, checkout CTA

---

## JS Modules

| Module | Trigger | Behaviour |
|---|---|---|
| `AnnounceBar` | init | CSS `animation: marquee` already handles scroll; module adds pause-on-hover |
| `Cart` | `data-add-to-cart` click | POST `/api/cart/add`, update `[data-cart-count]`, open drawer |
| `Gallery` | `data-pdp-thumb` click | Swap `[data-pdp-main]` background-image |
| `Quantity` | `data-qty-inc`/`data-qty-dec` | Update sibling `[data-qty-value]`, clamp ≥ 1 |

All PHP-rendered, all wired via `data-*` attributes. JS never builds HTML from scratch.

---

## Constraints

- No jQuery, React, Vue, npm, or build tools (CLAUDE.md)
- Every `echo` in PHP uses `e()` helper (XSS)
- Fonts via Google Fonts CDN (user preference)
- Demo images via `https://images.unsplash.com/photo-{id}?w=800` until real uploads exist
- CSRF token in every POST form and JS Fetch header
