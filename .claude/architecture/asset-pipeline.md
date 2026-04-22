# SwiftCart Asset Pipeline — Architecture

How CSS, JS, images, and fonts are delivered to the browser. **No build step, no npm, no bundler.** One optional PHP CLI command for production concatenation. That is the entire pipeline.

Rule source of truth: `.claude/rules/performance-rules.md` → "Asset delivery".

---

## Goals

- Near-zero repeat-visit asset cost (1-year immutable caching).
- Instant cache-bust when a file changes (content-hash query param).
- Dev experience: save file → refresh browser. Nothing to compile.
- Prod experience: optional one-command concat, still no tooling.
- Never exceed the lightness budget (25 KB JS gz, 25 KB CSS gz).

---

## Folder layout

```
themes/default/assets/
├── css/
│   ├── style.css          ← single main stylesheet
│   └── admin.css          ← admin panel (separate entry)
├── js/
│   ├── theme.js           ← entry: imports all modules
│   ├── theme.bundle.js    ← generated in prod by concat script, git-ignored
│   └── modules/
│       ├── cart.js
│       ├── toast.js
│       ├── search.js
│       ├── gallery.js
│       ├── variants.js
│       ├── checkout.js
│       └── filter.js
├── fonts/                  ← self-hosted woff2
└── images/                 ← theme imagery (logos, placeholders, icons)

public/assets/              ← global, non-themed (favicon, robots images, etc.)
```

---

## The `asset()` helper

```php
function asset(string $path): string
{
    static $manifest = [];                 // per-request in-memory cache

    if (isset($manifest[$path])) {
        return $manifest[$path];
    }

    $theme    = config('app.theme', 'default');
    $fsPath   = ROOT . "/themes/{$theme}/assets/{$path}";
    $urlPath  = "/themes/{$theme}/assets/{$path}";

    if (!is_file($fsPath)) {
        // Fallback to default theme
        $fsPath  = ROOT . "/themes/default/assets/{$path}";
        $urlPath = "/themes/default/assets/{$path}";
    }

    // In prod, read the hash manifest written at deploy time.
    // In dev, hash the file (cheap — OPcache + realpath cache help).
    $hash = isset($GLOBALS['__asset_manifest'][$path])
        ? $GLOBALS['__asset_manifest'][$path]
        : substr(md5_file($fsPath), 0, 8);

    return $manifest[$path] = $urlPath . '?v=' . $hash;
}
```

Used in templates:

```php
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<script defer src="<?= asset('js/theme.bundle.js') ?>"></script>
```

---

## Dev vs prod modes

`config/app.php`:

```php
return [
    'env'           => 'production',  // or 'development'
    'bundle_assets' => true,          // concat JS modules into theme.bundle.js
];
```

### Development
- `bundle_assets = false`
- `theme.js` loaded as `<script type="module">`
- Individual module files fetched as they're imported
- `asset()` hashes files on the fly (cheap with OPcache)
- Source-of-truth for dev: edit → save → hard refresh

### Production
- `bundle_assets = true`
- Run `php scripts/concat-assets.php` once at deploy
- Script concatenates `modules/*.js` + `theme.js` into `theme.bundle.js`
- Script writes `storage/cache/asset-manifest.php` with pre-computed hashes
- `asset()` reads the manifest (zero filesystem hashing per request)
- `<script defer src="<?= asset('js/theme.bundle.js') ?>"></script>` — a regular (non-module) script

---

## `scripts/concat-assets.php`

A ~100-line PHP CLI script. No dependencies.

```php
#!/usr/bin/env php
<?php
// Usage: php scripts/concat-assets.php [--theme=default]

declare(strict_types=1);

$theme   = 'default';  // parse --theme=… if provided
$themeDir = __DIR__ . "/../themes/{$theme}/assets";

// 1. Concat JS
$modules = glob("{$themeDir}/js/modules/*.js");
sort($modules);  // deterministic order
$entry   = file_get_contents("{$themeDir}/js/theme.js");

// Strip import statements; modules attach to window.SwiftCart anyway
$bundle  = "/* SwiftCart bundle — generated " . date('c') . " */\n";
$bundle .= "(function() { 'use strict';\n";
foreach ($modules as $mod) {
    $code = file_get_contents($mod);
    $code = preg_replace('/^import .*?;$/m', '', $code);
    $code = preg_replace('/^export default .*?;$/m', '', $code);
    $bundle .= "/* --- " . basename($mod) . " --- */\n{$code}\n";
}
$bundle .= $entry;  // entry runs init sequence
$bundle .= "\n})();\n";

file_put_contents("{$themeDir}/js/theme.bundle.js", $bundle);

// 2. Build manifest (file → 8-char md5)
$manifest = [];
foreach (recurse("{$themeDir}") as $file) {
    $rel = substr($file, strlen($themeDir) + 1);
    $manifest[$rel] = substr(md5_file($file), 0, 8);
}

file_put_contents(
    __DIR__ . '/../storage/cache/asset-manifest.php',
    '<?php return ' . var_export($manifest, true) . ';'
);

// 3. Report sizes
$raw  = filesize("{$themeDir}/js/theme.bundle.js");
$gz   = strlen(gzencode($bundle, 9));
echo "JS bundle: {$raw} bytes raw, {$gz} bytes gzipped\n";

if ($gz > 25 * 1024) {
    fwrite(STDERR, "WARN: JS bundle exceeds 25KB gzipped budget\n");
    exit(1);
}
```

Bootstrap loads the manifest on prod:

```php
// core/bootstrap.php
if (config('app.env') === 'production') {
    $manifestPath = ROOT . '/storage/cache/asset-manifest.php';
    if (is_file($manifestPath)) {
        $GLOBALS['__asset_manifest'] = require $manifestPath;
    }
}
```

---

## HTTP caching headers

`.htaccess` at `public/`:

```apache
<IfModule mod_headers.c>
    <FilesMatch "\.(css|js|woff2|jpg|jpeg|png|webp|avif|svg|ico)$">
        Header set Cache-Control "public, max-age=31536000, immutable"
    </FilesMatch>
</IfModule>

<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css application/javascript application/json image/svg+xml
</IfModule>
```

LiteSpeed hosts (Hostinger, A2) do Brotli automatically on top of this.

---

## Images

### Product images

- Stored under `storage/uploads/products/` (not web-accessible directly)
- Served via a PHP resize endpoint on first request, cached to `storage/cache/images/<hash>-<w>x<h>.<ext>`
- Second request onward: `.htaccess` rewrites to the cached file directly (PHP not invoked)
- Three sizes generated: 400w (grid), 800w (listing), 1600w (PDP zoom)

### `<picture>` usage

```html
<picture>
  <source type="image/avif" srcset="<?= image_url($p, 'avif', [400, 800]) ?>">
  <source type="image/webp" srcset="<?= image_url($p, 'webp', [400, 800]) ?>">
  <img
    src="<?= image_url($p, 'jpg', [800]) ?>"
    width="800" height="800"
    loading="lazy" decoding="async"
    alt="<?= e($p->name) ?>">
</picture>
```

### LCP image is special

The hero image and primary product image must:

- Be `loading="eager"` (or no `loading` attribute)
- Have `fetchpriority="high"`
- Be preloaded in the `<head>`:

```php
<link rel="preload" as="image" href="<?= $lcpImageUrl ?>" fetchpriority="high">
```

Never apply a blanket `loading="lazy"` to all images in a template.

---

## Fonts

- Self-hosted woff2 only, under `themes/<theme>/assets/fonts/`.
- One weight preloaded above the fold:

```php
<link rel="preload" as="font" type="font/woff2"
      href="<?= asset('fonts/body-regular.woff2') ?>" crossorigin>
```

- CSS uses `font-display: swap` always:

```css
@font-face {
    font-family: 'Body';
    src: url('../fonts/body-regular.woff2') format('woff2');
    font-weight: 400;
    font-display: swap;
}
```

- Subset to Latin where possible (reduces woff2 by 40–60%).
- **No Google Fonts CDN.** Self-host always — third-party DNS + TCP + TLS is worse than first-party on HTTP/2.

---

## CSS discipline

- One `style.css` per theme. No `@import` chains (extra round-trips).
- Use CSS custom properties for theming (`--sc-color-primary`, `--sc-radius`).
- No preprocessor. If you want nesting, modern CSS nesting works in browsers released after 2023.
- Admin CSS is a separate file loaded only on admin pages.
- Critical CSS is **not** inlined into cached HTML — see `performance-rules.md` for why.

---

## What never ships

- ❌ Google Fonts / any third-party font CDN
- ❌ FontAwesome / any webfont icon set — use SVG sprites
- ❌ External CSS frameworks (Bootstrap, Tailwind)
- ❌ Source maps in production (size + leak)
- ❌ `document.write`-style script injection
- ❌ Async analytics that blocks render
- ❌ `<link rel="stylesheet">` inside `<body>` (invalidates render tree)

---

## Testing asset-pipeline invariants

Covered by `scripts/perf-check.php`:

1. `theme.bundle.js` gzipped size ≤ 25 KB (hard ceiling 50 KB).
2. `style.css` gzipped size ≤ 25 KB (hard ceiling 40 KB).
3. Every `<img>` below the fold has `loading="lazy"` + `width` + `height`.
4. Every `<script>` has `defer` or `async` (except the one asset-manifest inliner, if any).
5. The asset manifest exists in production builds.
6. No `@import` statements inside `style.css`.
