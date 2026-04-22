# SwiftCart — Claude Code Master Context

## What is SwiftCart?

SwiftCart is a **lightweight, open source PHP 8.2 + Vanilla JS eCommerce CMS** built for small businesses. Think OpenCart but lighter, faster, more secure, and MIT licensed.

- **Tagline:** Fast stores for small business
- **License:** MIT
- **Target:** Small businesses on shared hosting (₹99–500/month plans)
- **Philosophy:** PHP renders everything. JS enhances it. No framework bloat.

---

## The Stack — memorise this

| Layer        | Technology          | Notes                                      |
|---|---|---|
| Language     | PHP 8.2+            | Strict types, named args, match, fibers    |
| Database     | MySQL 8 / MariaDB   | PDO only, prepared statements always       |
| Frontend     | Vanilla JS (ES2022) | NO jQuery, NO React, NO build step         |
| CSS          | Plain CSS           | CSS custom properties, no Sass/LESS        |
| Web server   | Apache / Nginx      | Apache .htaccess OR Nginx conf             |
| Local dev    | Docker              | docker-compose.yml in project root         |
| License      | MIT                 | NOT GPL — important for selling plugins    |

**Never suggest**: Laravel, Symfony, Composer packages, jQuery, React, Vue, npm, webpack, Tailwind, or any build tool. SwiftCart has zero external dependencies by design.

---

## Project Structure — every folder explained

```
swiftcart/
├── public/              ← WEB ROOT — point domain here (not project root)
│   ├── index.php        ← Front controller — ALL requests enter here
│   ├── .htaccess        ← Routes everything through index.php
│   └── assets/          ← Public CSS, JS, images (global, not theme)
│
├── core/                ← FRAMEWORK ENGINE — never edit these files
│   ├── bootstrap.php    ← Boots everything in sequence
│   ├── App.php          ← Creates Request, runs Router, dispatches
│   ├── Router.php       ← URL pattern matching → Controller@method
│   ├── Request.php      ← Wraps $_GET, $_POST, $_FILES safely
│   ├── Response.php     ← JSON responses, redirects, HTML output
│   ├── View.php         ← Theme resolver + template renderer
│   ├── Config.php       ← Dot-notation config access
│   ├── Autoloader.php   ← PSR-4 inspired, no Composer needed
│   ├── ErrorHandler.php ← Catches all errors, logs, shows friendly pages
│   └── helpers.php      ← Global functions: e(), url(), money(), dd()
│
├── app/                 ← YOUR MVC CODE — all business logic lives here
│   ├── Controllers/     ← Handle HTTP requests
│   │   ├── BaseController.php   ← All controllers extend this
│   │   ├── HomeController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   ├── OrderController.php
│   │   ├── AuthController.php
│   │   ├── AccountController.php
│   │   ├── SearchController.php
│   │   └── Api/         ← JSON endpoints called by JS Fetch
│   │       ├── CartController.php
│   │       ├── ProductController.php
│   │       ├── SearchController.php
│   │       ├── CouponController.php
│   │       └── OrderController.php
│   ├── Models/          ← Database layer (PDO)
│   │   ├── BaseModel.php        ← PDO connection, CRUD helpers
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── User.php
│   │   ├── Cart.php
│   │   ├── Coupon.php
│   │   └── Setting.php
│   ├── Middleware/      ← Gates that run BEFORE controllers
│   │   ├── AuthMiddleware.php
│   │   ├── GuestMiddleware.php
│   │   ├── CsrfMiddleware.php
│   │   └── RateLimitMiddleware.php
│   ├── Services/
│   │   ├── Mail/        ← Mailer.php, OrderMailer.php
│   │   ├── Cache/       ← FileCache.php (file-based, no Redis)
│   │   └── Payment/     ← PaymentInterface.php, PaymentManager.php
│   └── Hooks/
│       └── HookManager.php  ← WordPress-style action/filter hooks
│
├── routes/
│   ├── web.php          ← HTML page routes
│   └── api.php          ← JSON API routes (for JS Fetch)
│
├── config/              ← Written by installer, git-ignored
│   ├── app.php          ← name, url, debug, theme, timezone
│   ├── database.php     ← host, port, name, user, pass
│   ├── store.php        ← store name, currency, tax rate
│   └── mail.php         ← SMTP settings
│
├── themes/              ← Storefront UI
│   └── default/
│       ├── theme.json
│       ├── layouts/main.php     ← Master HTML wrapper
│       ├── pages/               ← home, product, cart, checkout…
│       ├── partials/            ← header, footer, cart-drawer…
│       ├── components/          ← star-rating, price, badge…
│       └── assets/
│           ├── css/style.css
│           └── js/theme.js      ← All JS: cart, toast, search, gallery
│
├── plugins/             ← Drop a folder here to install a plugin
│   └── stripe-gateway/
│       ├── plugin.json
│       ├── plugin.php
│       └── StripeGateway.php
│
├── admin/               ← Admin panel (separate entry point)
│   ├── index.php
│   ├── Controllers/
│   └── views/
│
├── database/
│   ├── migrations/      ← 001_create_products.php …
│   └── seeds/           ← Sample data for development
│
├── storage/             ← Writable by server — git-ignored
│   ├── cache/
│   ├── logs/
│   └── uploads/{products,avatars,temp}
│
├── install/             ← Setup wizard — locked after install
│   └── steps/
│
└── resources/lang/en/   ← Translation strings
```

---

## Key Architecture Decisions

### 1. Front Controller Pattern
Every request goes through `public/index.php`. The web root is `public/` — everything else is inaccessible from the browser. This is the #1 security feature.

### 2. Custom MVC — ~800 lines of core
No Laravel, no Symfony. We wrote our own lightweight MVC. This means:
- No Composer autoload overhead
- No 200 packages loaded on every request
- Every line is understood by the developer

### 3. PHP renders, JS enhances
Templates are `.php` files — plain PHP+HTML. No Twig, no Blade, no templating engine overhead. JS attaches behaviour via `data-*` attributes.

### 4. WordPress-style hook system
Plugins extend SwiftCart without touching core files:
```php
add_action('swiftcart_after_add_to_cart', function($product) { ... });
add_filter('swiftcart_product_price', function($price) { return $price * 0.9; });
```

### 5. Theme override hierarchy
```
themes/my-theme/product.php  →  overrides  →  themes/default/product.php
```
Only override what you change. Everything else falls back to default.

---

## Performance is a product feature — read these before writing code

- `.claude/rules/performance-rules.md` — the five pillars, non-negotiable
- `.claude/context/performance-budget.md` — hard numbers every PR is measured against
- `.claude/architecture/page-cache.md` — the biggest single perf win, fully specced
- `.claude/architecture/asset-pipeline.md` — no build step, hashed caching, image/font rules
- `.claude/architecture/database-drivers.md` — MySQL default + SQLite optional, behind one PDO abstraction
- `.claude/architecture/perf-middleware.md` — debug profiler + CLI budget checker

## Read the detailed docs in this folder

- `.claude/architecture/` — database schema, request lifecycle, JS modules, page cache
- `.claude/rules/` — PHP, JS, security, performance rules, naming conventions
- `.claude/context/` — brand info, roadmap, performance budget, what's built vs planned
- `.claude/commands/` — slash commands for common tasks
