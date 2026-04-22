# SwiftCart Performance Rules

SwiftCart targets **Indian shared hosting (₹99–500/month)** — Hostinger, Bluehost, MilesWeb, A2, cPanel/LiteSpeed stacks. Every performance decision is made against that hardware, not ideal-world benchmarks. The whole point of SwiftCart is that "we'll add Redis later" never happens because it doesn't need to.

These rules are **non-negotiable architectural commitments**. They sit alongside `php-rules.md`, `js-rules.md`, and `security-rules.md`.

---

## The Five Pillars

1. **File-based full-page HTML cache** for anonymous traffic.
2. **Hashed asset filenames** + 1-year immutable Cache-Control. No build step required.
3. **Design for OPcache; ignore JIT & preload** — both are locked on shared hosting.
4. **Single concatenated JS bundle in prod**, <25KB gzipped, always `defer`.
5. **MySQL default; SQLite as optional driver** behind a clean PDO abstraction.

If a feature violates one of these, the feature loses.

---

## 1. Page cache (the biggest single win)

### Rules

- The page cache lives at `storage/cache/pages/<sha1>.html` with a sibling `.meta` file for headers and expiry.
- The cache lookup happens at the **top of `public/index.php`**, after session start but **before** routing and autoloading the full app. The cached-hit path must include **no database queries**.
- Cache key = URL path + whitelisted query params (`page`, `sort`, `filter`, `per_page`) + currency + locale. Never include arbitrary query strings (cache-poisoning risk).
- **Skip the cache entirely** when any of these are true:
  - `$_SESSION['user_id']` is set (logged-in customer)
  - `$_SESSION['admin_id']` is set
  - `$_SESSION['cart_count']` > 0
  - A flash message is pending
  - Request method is not GET/HEAD
  - Request has a `_csrf` input or `X-CSRF-Token` header (mutation in flight)
- Dynamic widgets on cached pages (cart badge, "only 2 left in stock", "you viewed this") must be **client-hydrated** via fetch to an uncached API endpoint. Never render real cart counts or stock into cached HTML.
- Invalidation is **tag-based**: every cached page writes a tag index file listing the product/category IDs it mentions. On product save, delete all cache files referenced by `tags/product-<id>`. See `.claude/architecture/page-cache.md`.
- Stale-while-revalidate: serve stale HTML for up to 30s past expiry while regenerating via `register_shutdown_function()`. Prevents thundering herd on cache expiry.

### Anti-rules

- ❌ Never inline critical CSS into cached HTML. It bloats the cache 5–10× and blows ₹99 plan disk quotas (often 1GB).
- ❌ Never cache anything that varies by user, cart state, or stock.
- ❌ Never trust a cache key that includes unfiltered user input.

---

## 2. Asset delivery

### Rules

- Every static asset is referenced via `asset('css/style.css')`. The helper appends `?v=<md5>` computed once per asset per request (cached in a PHP array in memory).
- `.htaccess` sets `Cache-Control: public, max-age=31536000, immutable` on everything under `/assets/*`.
- CSS: plain CSS only. No Sass, no PostCSS. Use CSS custom properties for theming.
- JS in dev: native ES modules, one file per module, loaded with `<script type="module">`.
- JS in prod: a PHP CLI script (`scripts/concat-assets.php`) concatenates modules into `theme.bundle.js`. This is **not** a build step — it's a one-off command the user runs when deploying, gated by `config/app.php` → `bundle_assets`.
- Images: `<picture>` with AVIF → WebP → JPEG fallback. `loading="lazy"` + `decoding="async"` on all images below the fold. `width` and `height` attributes always present (CLS prevention).
- **Never lazy-load the LCP image.** The hero/product main image is `loading="eager"` + `fetchpriority="high"` and has a `<link rel="preload">` in the `<head>`.
- Fonts: self-hosted, `font-display: swap`, one weight preloaded for above-the-fold text, subset to Latin where possible.
- Enable `mod_deflate` (gzip) in `.htaccess`. LiteSpeed hosts do Brotli automatically.

### Anti-rules

- ❌ No `<link rel="modulepreload">` chains in prod — concatenated bundle beats it on HTTP/1.1 (many ₹99 plans).
- ❌ No HTTP/2 Server Push. Deprecated in Chrome since 2022.
- ❌ No aggressive minification that strips comments — breaks plugin developers. Hosts gzip for you.

---

## 3. PHP runtime discipline (designing for OPcache)

### Rules

- Assume OPcache is **on** (it is, on ~every Indian shared host in 2025) but **not tunable** by the user. Design the class graph to be small and stable.
- Autoloader must be **deterministic** — PSR-4-style class-to-file mapping, no filesystem scanning per request.
- Routes compile to a PHP array and are cached at `storage/cache/routes.php`. Regex rebuilds per request are not acceptable.
- Config compiles the same way to `storage/cache/config.php`.
- Target: **< 40 files included** per anonymous request, **< 80** per authenticated.
- Target: **< 8MB** PHP peak memory per request, hard ceiling **16MB**.
- Docs recommend (never require) `opcache.validate_timestamps=0` via per-user `.user.ini` on hosts that allow it.

### Anti-rules

- ❌ No `eval`, `create_function`, or runtime-generated PHP code. OPcache can't cache it.
- ❌ No runtime file-glob-based plugin discovery in the hot path — discovery happens once, output is cached.
- ❌ **No persistent PDO connections** (`PDO::ATTR_PERSISTENT`). Shared MySQL caps `max_user_connections` at ~25; persistent conns exhaust it and break live sites.
- ❌ Don't ship a `preload.php` as if it'll work. Shared users can't enable preload.
- ❌ Don't rely on JIT. Negligible gain on I/O-bound eCommerce code, and it's locked anyway.

---

## 4. JavaScript footprint discipline

### Rules

- **Hard budget: 25KB gzipped** for the entire storefront JS. Must be checked on every new module.
- All JS is `defer`ed. Never blocking.
- Modules are written as plain objects attached to `window.SwiftCart` so concatenation is trivial string-joining — no tree-shaking ever needed.
- Third-party widgets (chat, analytics) are opt-in via plugin, loaded with `async` after `load` event, and must declare their own KB weight in their `plugin.json`. The admin shows a running total.
- Debounce all `input` handlers (search, filters) — see `js-rules.md`.
- Use `requestIdleCallback` for non-urgent work (cart count refresh, prefetch, analytics pings).

### Anti-rules

- ❌ No jQuery, React, Vue, Alpine, htmx, Turbo. Ever.
- ❌ No bundler. If something needs a bundler, it's not allowed.
- ❌ No synchronous `localStorage` reads inside click handlers (breaks INP).

---

## 5. Database strategy

### Rules

- **MySQL 8 / MariaDB is the default.** cPanel gives it one-click, `mysqldump` is standard, and it handles concurrent checkouts correctly.
- **SQLite is supported as an optional driver** for single-seller hobby stores, local dev, and tests. Configured via `config/database.php` → `driver: 'sqlite'`.
- `BaseModel` abstracts away driver-specific SQL. No `ON DUPLICATE KEY UPDATE`, no backticks in query builders, no `RETURNING` — ANSI-ish SQL only.
- One PDO connection per request, held in `BaseModel::db()` singleton.
- Sessions: **file sessions by default.** Good for hundreds of concurrent users on shared. DB sessions are a config option, not the default.
- Search: MySQL `FULLTEXT` on a `products_search` table (name + description + tags) in NATURAL LANGUAGE MODE. Fine up to ~10k products. No Elasticsearch.
- Per-page query budget: **<8 queries anonymous, <12 authenticated, hard ceiling 15/20.** Enforce in debug mode.
- Cache `settings`, `categories`, and other slow-changing data to files, keyed by `<table>:<version-counter>`. Invalidate by bumping the version on write.

### SQLite viability cutoff

| Metric | SQLite fine | SQLite risky | Use MySQL |
|---|---|---|---|
| Products | < 5,000 | 5k–20k | > 20k |
| Orders / day | < 50 | 50–300 | > 300 |
| Concurrent checkouts | < 3 | 3–8 | > 8 |
| Admins editing at once | 1 | 2 | 3+ |

**Why SQLite breaks above that**: SQLite serializes writes at the database level. Checkout = 10+ writes in a transaction (inventory decrement, order insert, order items, payment log). Two simultaneous checkouts during a sale = one waits, and NFS-backed shared disks make file locking flaky (SQLite's own FAQ warns against NFS).

**Where SQLite wins inside SwiftCart regardless of main driver**: admin metadata (logs, cache index, rate-limit counters) can always use SQLite.

### Anti-rules

- ❌ Don't default to SQLite. It looks great on launch day with 3 orders and fails silently at the first real sale spike with "database is locked" errors.
- ❌ No MySQL-isms in shared query code.
- ❌ No per-request schema checks or `CREATE TABLE IF NOT EXISTS`. Migrations run explicitly.

---

## Traps (things that look smart but aren't)

- **JIT tuning**: 0–5% on eCommerce, locked on shared hosting anyway.
- **Preloading**: requires root, can't enable on shared.
- **Redis / Memcached**: unavailable on ₹99–500 plans.
- **HTTP/2 Server Push**: deprecated.
- **Service Workers for offline commerce**: huge complexity, cache-invalidation nightmare with stock/price, tiny real win for a small store.
- **CDN as an architectural assumption**: Cloudflare free tier is great, but design must be fast at origin. CDN is a bonus, not a crutch.
- **Inline critical CSS into every cached HTML**: bloats page cache 5–10×, blows disk quotas.
- **DB sessions "for scale"**: on shared hosting you will never scale past one box. File sessions win.
- **Aggressive minification**: strips debugging, breaks plugin developers.
- **Lazy-loading the LCP image**: instantly tanks LCP.

---

## Enforcement

- A debug-mode middleware reports per-request: peak memory, query count, files included, cache hit/miss, render time. Numbers show at the bottom of every HTML page when `app.debug=true`.
- A CLI script `scripts/perf-check.php` walks the theme bundle, HTML output of key pages, and reports budget violations. Run it before releasing a theme or plugin.
- The lightness budget (see `.claude/context/performance-budget.md`) is the ground truth for every "should we add this?" decision.
