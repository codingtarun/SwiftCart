# SwiftCart — Project Context & Brand

## Brand Identity

- **Name:** SwiftCart
- **Tagline:** Fast stores for small business
- **License:** MIT
- **Version:** 1.0.0-alpha (in development)
- **GitHub:** github.com/[your-username]/swiftcart
- **Audience:** Small business owners + freelance developers who build for them

### Brand Colours
| Role     | Hex       | Usage                                   |
|---|---|---|
| Primary  | `#1E3A5F` | Headings, nav, icon badge               |
| Accent   | `#F59E0B` | CTA buttons, "Cart" text, speed lines   |
| Gray     | `#6B7280` | Tagline, secondary text                 |
| White    | `#FFFFFF` | Backgrounds, icon internal              |

### Typography
- Wordmark: Arial Black / system-ui, weight 800
- UI: system-ui / -apple-system stack
- Code: monospace

---

## Who We Are Building For

### Primary User: Small Business Owner
- Sells physical products (clothes, food, crafts, electronics)
- Not technical — needs easy admin
- On budget — can't afford Shopify fees
- Wants to self-host on cheap shared hosting

### Secondary User: Freelance Developer
- Builds stores for clients
- Needs clean code they can customise
- Wants to sell themes/plugins on top
- PHP-comfortable, learning JS

---

## What's Built vs Planned

### Phase 1 — Foundation (in progress)
- [x] Project naming & branding (SwiftCart)
- [x] Folder structure defined
- [ ] Core framework (Router, Request, Response, View, Config)
- [ ] Autoloader
- [ ] Error handler
- [ ] Helper functions

### Phase 2 — Core MVC
- [ ] BaseController + all controllers
- [ ] BaseModel + all models
- [ ] All middleware (Auth, CSRF, RateLimit, Guest)
- [ ] Route definitions (web.php + api.php)

### Phase 3 — Storefront
- [ ] Default theme layout + pages
- [ ] Header, footer, cart-drawer partials
- [ ] Product card component
- [ ] theme.js — Cart module
- [ ] theme.js — Toast module
- [ ] theme.js — Search module
- [ ] theme.js — Gallery module
- [ ] theme.js — Variants module

### Phase 4 — Admin Panel
- [ ] Admin entry point + auth
- [ ] Dashboard with Chart.js analytics
- [ ] Product manager (CRUD + image upload)
- [ ] Order manager + status workflow
- [ ] Customer manager
- [ ] Settings panel
- [ ] Theme manager (upload + activate)
- [ ] Plugin manager (upload + activate)

### Phase 5 — Payments & Orders
- [ ] Stripe gateway (built-in plugin)
- [ ] PayPal gateway (built-in plugin)
- [ ] Cash on delivery
- [ ] Order confirmation emails
- [ ] PDF invoice generation

### Phase 6 — Plugin & Theme System
- [ ] HookManager (add_action, add_filter)
- [ ] Plugin loader (auto-discover from /plugins)
- [ ] Theme override resolution
- [ ] Child theme support (theme.json parent key)

### Phase 7 — Installer
- [ ] Web wizard (like WordPress 5-minute install)
- [ ] Requirements checker
- [ ] Database setup + migrations runner
- [ ] Admin account creation
- [ ] installer.lock after completion

### Phase 8 — Polish & Open Source Launch
- [ ] Full documentation
- [ ] Docker compose for local dev
- [ ] GitHub Actions CI
- [ ] Security audit
- [ ] v1.0.0 release

---

## Key Design Decisions (rationale)

| Decision | Why |
|---|---|
| No Composer | Zero cold-start overhead. Ships as a zip, runs anywhere |
| No jQuery | 30KB saved. Modern JS does everything. Prepares devs for React |
| No Twig/Blade | No compile step. Plain PHP is faster on cheap servers |
| Custom MVC | Teaches real PHP. 800 lines total. Every line understood |
| MIT not GPL | Allows selling premium themes/plugins without license conflict |
| Public/ web root | Single biggest security improvement over OpenCart |
| File cache | No Redis/Memcache needed. Works on shared hosting |
| PHP 8.2 min | Modern features, JIT, no legacy dead weight |

---

## Selling Strategy (future)

- Core: Free & open source on GitHub (MIT)
- Revenue streams:
  1. Premium themes (₹2,000–8,000 per theme)
  2. Premium plugins — payment gateways, shipping, SEO (₹1,000–5,000)
  3. Setup & customisation service
  4. SwiftCart Cloud (hosted version, future)

---

## Comparison vs Competitors

| Feature           | SwiftCart | OpenCart  | WooCommerce |
|---|---|---|---|
| Install size      | ~3MB      | ~18MB     | ~50MB+      |
| Dependencies      | Zero      | Some      | WordPress   |
| jQuery            | No        | Yes       | Yes         |
| Templating        | PHP       | Twig      | PHP (Blade opt) |
| License           | MIT       | GPL v3    | GPL v2      |
| Shared hosting    | Fast      | Medium    | Slow        |
| Plugin system     | Hooks     | Events    | WP hooks    |
