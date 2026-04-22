# SwiftCart Lightness Budget

These are the numbers SwiftCart is designed against. They assume **Indian shared hosting (₹99–500/month)** with a visitor on **4G mobile**. If a PR, theme, or plugin pushes any metric past its **hard ceiling**, it does not ship.

Measured in debug mode via the performance middleware + `scripts/perf-check.php`.

---

## Server-side budgets

| Metric | Target | Hard ceiling |
|---|---|---|
| TTFB (cache hit, anonymous) | < 100ms | 200ms |
| TTFB (dynamic, logged-in) | < 350ms | 600ms |
| DB queries per page (anonymous) | < 8 | 15 |
| DB queries per page (authenticated) | < 12 | 20 |
| PHP peak memory per request | < 8 MB | 16 MB |
| Files included per request (OPcache footprint) | < 40 | 80 |
| Render time (PHP + DB, excluding network) | < 150ms | 400ms |

---

## Client-side budgets

| Metric | Target | Hard ceiling |
|---|---|---|
| LCP (product page, 4G mobile) | < 2.0s | 2.5s |
| INP | < 150ms | 200ms |
| CLS | < 0.05 | 0.1 |
| HTML page weight (gzipped) | < 30 KB | 50 KB |
| Total CSS (gzipped) | < 25 KB | 40 KB |
| Total JS (gzipped) | < 25 KB | 50 KB |
| LCP image weight | < 80 KB | 150 KB |
| Total page weight, first paint | < 180 KB | 300 KB |
| HTTP requests, first paint | < 15 | 25 |

---

## Per-module JS budgets (gzipped)

Rough allocation inside the 25 KB total. A module going over its slice eats another's — negotiate before shipping.

| Module | Target | Ceiling |
|---|---|---|
| Core (`theme.js` bootstrap + helpers) | 2 KB | 4 KB |
| Cart | 4 KB | 6 KB |
| Toast | 1 KB | 2 KB |
| Search | 3 KB | 5 KB |
| Gallery | 3 KB | 5 KB |
| Variants | 3 KB | 5 KB |
| Checkout | 4 KB | 7 KB |
| Filter | 3 KB | 5 KB |

---

## Plugin budgets

Every plugin declares its weight in `plugin.json`:

```json
{
  "weight": {
    "js_kb_gzipped": 2.4,
    "css_kb_gzipped": 1.1,
    "php_memory_mb": 0.5,
    "queries_added_per_page": 1
  }
}
```

The admin shows a running total across installed plugins. If enabling a plugin would push the store past a hard ceiling, the admin warns before activation.

---

## How these budgets were derived

- **TTFB targets**: a warm OPcache + page-cache hit on a Hostinger Premium / LiteSpeed box serves a static HTML file in ~30–80ms. 100ms target leaves headroom; 200ms ceiling is where perceived speed starts to suffer.
- **LCP 2.0s on 4G**: Google's Core Web Vitals "Good" threshold is 2.5s. We hold a 500ms buffer for India's network variability.
- **25 KB JS gzipped**: Hotwire Turbo alone is ~40 KB and htmx is ~14 KB. We own every line, so we should beat both comfortably.
- **DB query counts**: typical product page needs product + images + category + related + reviews + settings + cart count = 7. Anything beyond means someone added an N+1.
- **PHP memory**: SwiftCart's own core target is <3 MB. The 8 MB target leaves room for a theme and a few plugins.
- **Files included < 40**: OPcache shared memory on shared hosts is often capped at 64–128 MB across all tenants. Frugal file graphs keep us a good neighbour.

---

## When a ceiling is about to break

In priority order:

1. **Is this doing work on every request that could be cached?** Most overages are uncached repeated work.
2. **Is there an N+1 query?** Measure with the debug middleware.
3. **Is a plugin the culprit?** Disable and remeasure.
4. **Can the work move client-side (hydration) or to a cron?**
5. **If none of the above** — the feature may not belong in SwiftCart core. Make it a plugin.

Never "just raise the ceiling." The ceilings are the product.
