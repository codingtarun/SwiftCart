# SwiftCart — Build Progress

Track of every session: what was built, what was learned, what's next.

---

## Session 1 — Foundation (2026-04-15) ✅ COMPLETE

**Goal:** Set up the project skeleton — front controller, autoloader, bootstrap.

### Completed
- [x] Market research, positioning, monetisation strategy, learning roadmap (see `.claude/memory/`)
- [x] Decided: zero Composer dependencies — custom PSR-4 autoloader instead
- [x] Deleted root `index.php` (was just `phpinfo()`)
- [x] Created folder structure:
  ```
  public/
  core/
  app/Controllers/
  app/Models/
  app/Middleware/
  app/Services/
  config/
  storage/logs/
  storage/cache/
  storage/uploads/
  ```
- [x] Created `public/index.php` — front controller, defines `ROOT`, loads bootstrap
- [x] Created `public/.htaccess` — routes all non-file/folder URLs through `index.php`
- [x] Created `core/Autoloader.php` — custom PSR-4 autoloader, replaces Composer entirely
- [x] Created `core/bootstrap.php` — boots app in sequence (constants → autoloader)
- [x] Proved autoloader works — `HomeController` loaded with zero `require` statements
- [x] Fixed dev server command: `php -S 127.0.0.1:8001 -t public/` (the `-t` flag sets doc root)

### Concepts Learned This Session
- `declare(strict_types=1)` — strict typing, must be first line of every PHP file
- `define()` and path constants (`ROOT`, `CORE`, `APP` etc.)
- `dirname(__DIR__)` — walk up the directory tree regardless of server path
- Front Controller Pattern — every request enters through one file
- What Composer actually does (and why we don't need it)
- `spl_autoload_register()` — how PHP finds class files automatically
- PSR-4 convention — namespace backslash maps to directory separator

### Challenge (do before Session 2)
- Finish `.htaccess`, `Autoloader.php`, and `bootstrap.php`
- Add `app/Controllers/HomeController.php` and prove the autoloader finds it without any `require`

---

## Session 2 — Config, Helpers, ErrorHandler (2026-04-16) ✅ COMPLETE

**Goal:** Config loading, global helpers, and error handling.

### Completed
- [x] Created `config/app.php` — app name, URL, debug mode, timezone
- [x] Created `config/store.php` — store name, currency, tax rate
- [x] Created `core/Config.php` — dot-notation config reader with file caching
- [x] Created `core/helpers.php` — `e()`, `url()`, `money()`, `dd()` global functions
- [x] Created `core/ErrorHandler.php` — catches errors, exceptions, and fatal shutdowns
- [x] Wired helpers and ErrorHandler into `core/bootstrap.php`
- [x] Confirmed error handler shows dark debug page in debug mode

### Concepts Learned This Session
- `return [...]` in config files — `require` returns a value, not just runs code
- Debug mode security — never `true` on production, leaks paths/queries/credentials
- Dot-notation array walking — `array_shift()` removes AND returns in one step
- `htmlspecialchars()` and XSS — how `e()` converts `<script>` into safe entities
- `?>` closes PHP mode even inside `//` comments — never use closing tags in PHP files
- Three PHP error pipelines — `set_error_handler`, `set_exception_handler`, `register_shutdown_function`
- Fatal errors bypass the normal handler — need `register_shutdown_function` separately
- `FILE_APPEND | LOCK_EX` — append to log file safely under concurrent requests

### Bug Fixed This Session
- `?>` inside a comment closed the PHP block — everything below printed as raw text

---

## Session 3 — Request, Response, Router, App (2026-04-16) ✅ COMPLETE

**Goal:** The app responds differently to different URLs for the first time.

### Completed
- [x] Created `core/Request.php` — wraps $_GET, $_POST, $_SERVER, JSON body, route params
- [x] Created `core/Response.php` — sends HTML, JSON, and redirects cleanly
- [x] Created `core/Router.php` — matches URL patterns to controller methods with regex
- [x] Created `core/App.php` — boots the request/response/router cycle
- [x] Created `routes/web.php` + `routes/api.php`
- [x] Created `app/Controllers/HomeController.php` — first real controller
- [x] Wired `App::run()` into bootstrap — full request lifecycle working
- [x] Visiting `/` shows "SwiftCart is working!" via HomeController@index

### Concepts Learned This Session
- Superglobals — why we wrap $_POST/$_GET/$_SERVER in a Request object
- `php://input` — how JS fetch() JSON data bypasses $_POST entirely
- `header()` — must be called before any echo; sends HTTP response headers
- `exit()` after redirect — without it PHP keeps running code after the browser leaves
- Double backslash `\\` in strings — one backslash is an escape character, `\\` = literal `\`
- Regex named capture groups — `(?P<slug>[^/]+)` extracts URL params by name
- Route pattern → regex — `{slug}` becomes `(?P<slug>[^/]+)` automatically
- `array_filter` with `ARRAY_FILTER_USE_KEY` — keep only named regex match keys

### Request Lifecycle (now complete)
```
Browser → Apache → public/index.php → bootstrap.php → App::run()
  → routes/web.php (register routes)
  → Router::dispatch()
  → match URL pattern
  → Controller@method(Request, Response)
  → Response::send() → Browser
```

---

## Session 4 — View System & BaseController (2026-04-16) ✅ COMPLETE

**Goal:** Real HTML templates instead of echo strings in controllers.

### Completed
- [x] Created `core/View.php` — template renderer with theme fallback
- [x] Created `app/Controllers/BaseController.php` — `$this->view()`, `$this->redirect()`, `$this->json()`
- [x] Created `themes/default/layouts/main.php` — master HTML layout with `$content` slot
- [x] Created `themes/default/pages/home.php` — first real template
- [x] Updated `HomeController` to extend BaseController and call `$this->view()`
- [x] Full page renders: title, currency, money format, store name, year

### Concepts Learned This Session
- Output buffering — `ob_start()` / `ob_get_clean()` captures echo before it reaches the browser
- `extract()` — converts array keys into variables in the current scope
- `EXTR_SKIP` — prevents extract() from overwriting existing variables
- Double underscore naming `$__file` — protects engine variables from template data collisions
- Template inheritance — layout wraps the page; page doesn't know about the layout
- `$content` slot — layout echoes `<?= $content ?>` where the page HTML goes

### Full MVC Flow (now working)
```
HomeController::index()
  → $this->view('pages/home', ['title' => '...'])
  → View::render()
    → renderFile(pages/home.php) → $content
    → renderFile(layouts/main.php, data + $content)
  → Response::send(html)
  → Browser
```

---

## Session 5 — (upcoming)

**Goal:** Database connection + `app/Models/BaseModel.php` — the first real data layer.

---

## Phases Overview

| Phase | Description | Status |
|---|---|---|
| 1 | Foundation — autoloader, bootstrap, helpers, error handler | 🔄 In progress |
| 2 | Core MVC — Router, Request, Response, Controllers, Models, Middleware | ⏳ Pending |
| 3 | Storefront — default theme, pages, partials, JS modules | ⏳ Pending |
| 4 | Admin Panel — dashboard, product/order/customer manager | ⏳ Pending |
| 5 | Payments & Orders — Stripe, PayPal, COD, email, invoices | ⏳ Pending |
| 6 | Plugin & Theme System — hooks, plugin loader, theme override | ⏳ Pending |
| 7 | Installer — web wizard, requirements checker, migrations | ⏳ Pending |
| 8 | Polish & Launch — docs, Docker, CI, security audit, v1.0.0 | ⏳ Pending |
