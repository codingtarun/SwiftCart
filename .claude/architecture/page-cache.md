# SwiftCart Page Cache — Architecture

The page cache is SwiftCart's single biggest performance win. On a ₹200/month box it drops TTFB from ~400ms to ~50ms for anonymous product and category pages. This document is the ground truth for how it works.

Rule source of truth: `.claude/rules/performance-rules.md` → "Page cache".

---

## Goals

- Serve anonymous visitors pre-rendered HTML with **no database queries** on the hit path.
- Never lie about cart state, stock, or prices.
- Invalidate precisely — when product 42 changes, only caches that reference product 42 die.
- Work on plain shared hosting with no daemon, no cron dependency, no Redis.
- Survive a traffic spike without thundering-herd regeneration.

---

## Storage layout

```
storage/cache/pages/
├── <sha1>.html         ← rendered body
├── <sha1>.meta         ← headers + generated_at + expires_at + tags[]
└── tags/
    ├── product-42      ← newline-separated list of <sha1> keys
    ├── category-5
    └── settings        ← bumped on any store-wide setting change
```

- One HTML file + one meta file per cached page.
- Tag index files are plain text, append-only during a generate, rewritten on invalidation.
- All under `storage/` so they're git-ignored and host-writable.

---

## Cache key

```
key = sha1(
    scheme + host + path + '?' +
    whitelisted_query_string +
    '|currency=' + currency +
    '|locale=' + locale
)
```

Whitelisted query params: `page`, `sort`, `filter`, `per_page`, `q` (search). Any other query param is **ignored** for the key (prevents cache-poisoning via `?utm_*`).

---

## Request flow

```
public/index.php:
  1. define ROOT, require core/bootstrap.php (paths + config only, no DB)
  2. session_start()                                ← needed to check login/cart
  3. PageCache::tryServe($request)
       ├── if method not GET/HEAD        → MISS, continue
       ├── if $_SESSION['user_id']       → MISS, continue
       ├── if $_SESSION['admin_id']      → MISS, continue
       ├── if $_SESSION['cart_count']>0  → MISS, continue
       ├── if flash pending              → MISS, continue
       ├── if cookie 'no_cache' set      → MISS, continue
       ├── compute key
       ├── if file exists AND fresh      → HIT: echo + exit (DONE)
       ├── if file exists AND stale<=30s → STALE HIT: echo + register shutdown revalidate
       └── else                          → MISS, continue
  4. Full app boot (router, controllers, DB, view)
  5. If response is cacheable, PageCache::store($key, $html, $tags)
  6. Send response
```

The **hit path touches zero database connections.** It opens the session, reads one file, echoes it, exits. That's it.

---

## What makes a response cacheable on the write path

A response is stored only if all are true:

- Controller called `$this->cacheable($ttl, $tags)` before rendering
- HTTP status is 200
- No `Set-Cookie` added during the request
- No flash message was set
- User is still anonymous at render time
- Response body is HTML (not JSON, not a redirect)

Controllers opt in explicitly:

```php
public function show(Request $request): void
{
    $product = Product::findBySlug($request->param('slug'));
    if (!$product) { $this->notFound(); return; }

    $this->cacheable(ttl: 3600, tags: [
        'product-' . $product->id,
        'category-' . $product->category_id,
        'settings',
    ]);

    $this->view('pages/product', ['product' => $product]);
}
```

---

## Dynamic content on cached pages

Cached HTML contains **placeholders**, not real values. The client hydrates them after page load:

```html
<!-- in cached HTML -->
<span class="sc-cart-badge" data-cart-count>…</span>
<span class="sc-stock" data-product-stock="42">…</span>
<div class="sc-recently-viewed" data-hydrate="recently-viewed"></div>
```

Hydration endpoints (never cached):

| Endpoint | Purpose |
|---|---|
| `GET /api/cart/mini` | cart count + total for header badge |
| `GET /api/stock?ids=1,2,3` | live stock for visible products |
| `GET /api/recently-viewed` | per-session list |

`theme.js` fires a single batched hydration call on `DOMContentLoaded` covering every `data-hydrate`-marked element on the page.

---

## Invalidation

Tag-based, synchronous on write.

```php
// Model hooks
Product::saved(function (Product $p) {
    PageCache::invalidateTag('product-' . $p->id);
    PageCache::invalidateTag('category-' . $p->category_id);
});

Category::saved(fn(Category $c) => PageCache::invalidateTag('category-' . $c->id));
Setting::saved(fn()            => PageCache::invalidateTag('settings'));
```

`invalidateTag($tag)`:

1. Reads `storage/cache/pages/tags/<tag>`.
2. `unlink()`s each listed `.html` and `.meta` file.
3. Truncates the tag file.

This is O(number of cached pages mentioning that tag), which is small — typically 10–200 files. Fast enough to do synchronously on save.

**Full wipe**: `PageCache::flush()` deletes the entire `storage/cache/pages/` tree. Called on deploy or after schema changes.

---

## Stale-while-revalidate (thundering-herd prevention)

When a cache entry is `expired_at < now <= expired_at + 30s`:

1. Serve the stale HTML immediately.
2. `register_shutdown_function` fires after `fastcgi_finish_request()` / flush.
3. The shutdown handler re-runs the controller internally and writes a fresh cache entry.
4. Other requests during the 30s grace window also see the stale copy — they don't all stampede.

A lock file (`storage/cache/pages/<sha1>.lock`, `flock()`-based) ensures only the first shutdown handler regenerates; others bail out.

---

## What is NEVER cached

- Anything under `/admin/*`
- Anything under `/api/*`
- Any POST, PUT, PATCH, DELETE
- Any response while logged in (customer or admin)
- Cart, checkout, account pages
- Search results **containing user-specific recommendations** — plain search results are fine
- Pages that read `$_SESSION` for output

---

## Config

`config/app.php`:

```php
return [
    // ...
    'page_cache' => [
        'enabled'        => true,   // master switch
        'default_ttl'    => 3600,   // seconds
        'stale_window'   => 30,     // seconds of stale-while-revalidate
        'max_pages'      => 5000,   // LRU-evict when exceeded
        'max_bytes'      => 104857600, // 100 MB total cache size cap
    ],
];
```

When `max_pages` or `max_bytes` is exceeded, a lightweight LRU eviction runs (sort by `mtime`, delete oldest until under cap). Runs opportunistically on MISS, rate-limited to once per minute via a flag file.

---

## Admin controls

In the admin Performance panel:

- Cache hit rate (last 1000 requests, tracked in a ring buffer)
- Current cache size (file count + MB)
- "Flush page cache" button
- "Flush by tag" (for debugging)
- Top 10 cached pages by hit count

---

## Debug mode

When `app.debug=true`:

- Every response includes `X-SwiftCart-Cache: HIT|MISS|STALE|BYPASS:<reason>` header.
- Debug HTML comment at end of page: `<!-- cache: MISS, ttl: 3600, tags: [product-42, category-5] -->`
- The performance middleware footer shows cache status, generate time, and the tag list.

---

## Testing invariants

These must hold and are covered by tests:

1. A logged-in request **never** returns a cached body.
2. A request with `cart_count>0` **never** returns a cached body.
3. Saving product X **always** invalidates every cached page tagged `product-X`.
4. Two simultaneous misses on the same key produce **one** regeneration (flock).
5. Cache files are **never** served with a stale URL (hash query param asset invalidation separately).
6. A cached page served to a visitor **never** exposes another user's session data in the HTML. (Paranoia check: lint templates for anything that reads `$_SESSION` and emits it.)

---

## Anti-patterns (do not do these)

- ❌ Caching logged-in pages "because they're slow" — use fragment caches instead.
- ❌ Inlining the cart badge real value into the cached HTML.
- ❌ Using query-string order as part of the key (normalize first).
- ❌ Caching based on `$_SERVER['HTTP_USER_AGENT']` — cache explosion for no gain.
- ❌ Writing invalidation logic in controllers. It belongs in model events.
- ❌ Background-regenerating via a cron loop — use shutdown-function SWR instead.
