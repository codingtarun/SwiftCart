# SwiftCart Performance Middleware & CLI Checker

Two tools enforce the lightness budget in daily use:

1. **`DebugMiddleware`** — a runtime profiler that runs only when `app.debug=true`, printing per-request metrics into every HTML page.
2. **`scripts/perf-check.php`** — a CLI lint that crawls the theme, JS bundle, and a handful of rendered pages, then reports budget violations with exit code.

Budget source of truth: `.claude/context/performance-budget.md`.

---

## DebugMiddleware

### What it captures per request

- Wall-clock time from bootstrap start → response flush.
- PHP peak memory (`memory_get_peak_usage(true)`).
- Count of files included (`count(get_included_files())`).
- Count of DB queries + total query time (wrapped PDO).
- Page cache status: HIT / MISS / STALE / BYPASS(reason).
- Template render time (view resolver).
- Session size in bytes.
- Response size (bytes, pre-gzip).

### Where it reports

1. **Footer block** injected just before `</body>` in HTML responses:

```
┌─ SwiftCart Debug ─────────────────────────────────────┐
│ 42ms total  ·  8 queries (3ms)  ·  6.2MB mem          │
│ 37 files included  ·  cache: MISS  ·  session: 420 B  │
│ template: product.php  ·  render: 11ms                │
│ ⚠ DB query budget (8) — at ceiling                    │
└───────────────────────────────────────────────────────┘
```

2. **Response headers** (always on in debug):
```
X-SwiftCart-Cache: MISS
X-SwiftCart-Queries: 8
X-SwiftCart-Memory: 6291456
X-SwiftCart-Time: 42
```

3. **Warning comments** in HTML when any metric is between target and ceiling:
```html
<!-- PERF WARN: queries=8 (target 8, ceiling 15) -->
```

4. **Error comments** when a metric **exceeds** a ceiling (also logged to `storage/logs/perf.log`):
```html
<!-- PERF FAIL: memory=17MB exceeds ceiling 16MB -->
```

### How it hooks in

`DebugMiddleware` wraps the entire request. It does **nothing** when `app.debug=false` — zero overhead in production.

```php
class DebugMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!config('app.debug')) {
            return $next($request);
        }

        $start       = hrtime(true);
        $startMemory = memory_get_usage(true);

        // Wrap PDO for query counting
        PerfCollector::begin();

        $response = $next($request);

        $metrics = [
            'time_ms'     => (hrtime(true) - $start) / 1e6,
            'peak_memory' => memory_get_peak_usage(true),
            'files'       => count(get_included_files()),
            'queries'     => PerfCollector::queryCount(),
            'query_time'  => PerfCollector::queryTime(),
            'cache'       => $request->attributes->get('cache_status', 'MISS'),
        ];

        if ($response->isHtml()) {
            $response->setContent(
                $this->injectDebugFooter($response->getContent(), $metrics)
            );
        }

        $this->setHeaders($response, $metrics);
        $this->flagBudgetViolations($metrics);

        return $response;
    }
}
```

### PDO wrapping for query metrics

`BaseModel::db()` returns a wrapped PDO in debug mode:

```php
if (config('app.debug')) {
    return new ProfiledPDO($realPdo);  // times every prepare/execute
}
```

`ProfiledPDO` extends `PDO`, intercepts `prepare()` to return a `ProfiledStatement` that times `execute()` calls and logs the SQL + bound params. This gives:

- Exact query count
- Slow-query log (> 5ms)
- Detection of N+1 patterns (same SQL template run N times in a request)

The N+1 detector prints a distinct warning:

```
<!-- PERF WARN: N+1 detected — "SELECT * FROM images WHERE product_id = ?" ran 12 times -->
```

---

## Page-cache dev toolbar

When debug mode is on and a page is served from cache, a tiny pill appears bottom-right:

```
[cache HIT · age 34s · tags: product-42, settings]
```

Clicking it flushes just that cache entry and reloads. Invisible in production.

---

## `scripts/perf-check.php`

A CLI tool the developer (or CI) runs to validate the whole project against the budget. No PHPUnit, no tooling — plain PHP.

### What it does

```
$ php scripts/perf-check.php

SwiftCart Performance Check
───────────────────────────

Asset budgets
  JS bundle .............. 18.4 KB gz  ✓ (target 25)
  CSS style.css .......... 22.1 KB gz  ✓ (target 25)
  LCP hero image .........  68 KB       ✓ (target 80)

Static analysis (theme templates)
  <script> without defer ........ 0 found  ✓
  <img> without width/height .... 2 found  ✗ themes/default/pages/home.php:45,52
  <img> below-fold no lazy ...... 1 found  ✗ themes/default/pages/category.php:88
  inline onclick attributes ..... 0        ✓

Render sample (starts temporary PHP server, requests pages)
  GET /           ·  84 ms  ·  6 queries  ·  5.1 MB  ·  HTML 24 KB gz  ✓
  GET /products   ·  112 ms ·  9 queries  ·  5.8 MB  ·  HTML 31 KB gz  ⚠ queries 9>8
  GET /product/x  ·  98 ms  ·  7 queries  ·  5.4 MB  ·  HTML 29 KB gz  ✓
  GET /cart       ·  68 ms  ·  4 queries  ·  4.9 MB  ·  HTML 18 KB gz  ✓

Driver-portability lint (app/Models/**)
  MySQL-isms ..................... 0 found  ✓
  Raw backticks .................. 0 found  ✓

Summary
  2 warnings, 1 failure.  Exit code 1.
```

Exit code **0** = all targets green. **1** = at least one hard-ceiling violation. Non-zero blocks CI if/when CI exists.

### Implementation outline

```php
#!/usr/bin/env php
<?php
declare(strict_types=1);

$failures = 0;
$warnings = 0;

// 1. Asset sizes
check_size('themes/default/assets/js/theme.bundle.js', 25 * 1024, 50 * 1024);
check_size('themes/default/assets/css/style.css',      25 * 1024, 40 * 1024);

// 2. Theme template lint (grep-like)
lint_templates_for_defer();
lint_templates_for_img_attrs();
lint_templates_for_inline_onclick();

// 3. Render sample — start PHP built-in server, curl key pages, parse X-SwiftCart-* headers
start_php_server();
foreach (['/', '/products', '/product/demo', '/cart'] as $path) {
    sample_request($path);
}
stop_php_server();

// 4. Driver-portability lint — grep app/Models/** for banned patterns
lint_no_backticks();
lint_no_mysql_isms();

exit($failures > 0 ? 1 : 0);
```

Each `check_*` / `lint_*` function prints one line and increments `$failures` or `$warnings` against the budget numbers from `performance-budget.md`.

### Running it

- Manually: `php scripts/perf-check.php` before pushing
- From the admin: "Run performance check" button in the admin Performance panel
- From CI (future): GitHub Actions job runs the script on PRs

---

## Logs

`storage/logs/perf.log` collects all ceiling violations in production:

```
[2026-04-22 14:03:11] PERF FAIL /product/blue-shoes memory=18MB ceiling=16MB
[2026-04-22 14:03:12] PERF FAIL /category/shirts queries=22 ceiling=15
```

One line per violation, rotated weekly. The admin Performance panel reads this to surface chronic issues.

---

## Anti-patterns

- ❌ Making `DebugMiddleware` do **any** work in production. Guard with `if (!debug) return $next($request);` at the top.
- ❌ Wrapping PDO in production. The wrapper costs ~5% per query — unacceptable when nothing reads the numbers.
- ❌ Silencing a budget violation by raising the ceiling. The ceilings are the product.
- ❌ Running `perf-check.php` as a request. CLI only.
- ❌ Committing `storage/logs/perf.log` — git-ignored.
