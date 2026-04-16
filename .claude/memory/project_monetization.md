---
name: SwiftCart Monetisation Strategy
description: The three-tier revenue model, hard rules (no Pro edition, no paid gateways), price anchors for the Indian market, and services ladder
type: project
originSessionId: b745e4cc-e9f7-4fce-ae81-fd71560fbdab
---
## The three-tier model

**Tier 1 — Free core, MIT, no crippleware.**
Full real-store functionality: catalogue, variants, cart, checkout, orders, GST-compliant tax, coupons, accounts, basic shipping, file cache, one starter theme, plugin system, installer, admin, basic analytics, emails, COD gateway, Stripe plugin wired as a worked example. A real store must be able to run on free core forever.

**Tier 2 — One-time paid themes and plugins, lifetime updates for the major version.**
- Premium themes: ₹1,500–4,000 (niche themes up to ₹6,000–10,000 with demo content).
- Premium utility plugins: ₹800–2,500 (invoice PDF customiser, abandoned cart, advanced shipping, SEO toolkit, bundle builder, GST HSN plugin).
- **Payment gateway plugins: always free.** Never charge for Razorpay, PayU, Stripe, Paytm, PhonePe, PayPal integrations.

**Tier 3 — Recurring revenue via services and hosting, not core software.**
- SwiftCart Cloud (v2+, not v1): ₹399 / ₹899 / ₹1,999 monthly tiers. Killer differentiator: customers can one-click export their entire store to self-hosted at any time.
- Migration services: ₹15,000–40,000 per WooCommerce/Shopify migration (productised).
- Certified partner directory: small annual fee (₹2k–5k) for freelancer listings, value = lead pipeline.
- Priority support contracts: ₹1,000–3,000/month with SLA.
- Commercial white-label licence for agencies: ₹50,000–2,00,000/year.

## Hard rules — never break these

1. **No "SwiftCart Pro" edition with extra features missing from free.** This kills community trust the moment it ships. Adobe did this to Magento Community — do not repeat.
2. **Never charge for payment gateway plugins.** #1 OpenCart complaint; destroys goodwill; make money on themes/utilities/services instead.
3. **One-time purchases for Tier 2, not subscriptions.** The ₹800–6,000/month target audience has predictability-sensitivity, not rupee-sensitivity. Auto-renewals break trust.
4. **No publisher fee for third-party plugin marketplace.** Curate, don't tollgate.
5. **Free core is actually free.** Anything that gates a "real store" feature behind payment is a betrayal.

**Why:** These rules protect the community moat, which is the durable asset. Violating any one of them has destroyed comparable projects in the past (Magento Community, OpenCart gateway controversy, ThemeForest publisher fatigue).

**How to apply:** If a future monetisation idea requires breaking one of these rules, reject it regardless of short-term revenue. The rules are load-bearing.

## Price sensitivity map (Indian small business market)

| Tier | Monthly all-in commerce spend | Current tolerance |
|---|---|---|
| Hobby | ₹200–600 | Free WooCommerce + ₹199 hosting |
| Serious small | ₹800–2,500 | Woo + ₹499 hosting + 1–2 cheap plugins OR Shopify Lite |
| Growing small | ₹2,500–6,000 | Shopify Basic OR Woo + Elementor + paid theme |
| Established | ₹6,000–20,000 | Shopify standard + 3–5 apps (complains loudly but stays) |
| Mid-market edge | ₹20,000+ | Shopify Advanced / custom Magento / bespoke Laravel |

**Beachhead:** ₹800–6,000 tier — too big for free WooCommerce, too small for Shopify Basic plus apps. Perhaps 2–3 million businesses in India.

**Why:** This is where customers are simultaneously aware of platform pain AND able to pay modest one-time fees without flinching. Any higher tier and Shopify wins on convenience; any lower tier and customers can't pay at all.

## The GST HSN plugin = the killer niche
GST-compliant invoicing with HSN codes, e-invoicing thresholds, inter-state vs intra-state correctness, correct rounding is not done properly on any existing open-source platform. Indian shops hate what they currently have. This single plugin could out-earn all other premium plugins combined in the Indian market.

**How to apply:** When the plugin marketplace opens, this is the flagship premium plugin to build and promote first.

## SwiftCart Cloud — not v1
Hosted version is a major opportunity but has its own product surface (signup, billing, tenant isolation, backups, SSL, staging, monitoring). 6–12 months of work after self-hosted is solid. Build self-hosted first, get 1,000 real installs, then launch Cloud. **Design the self-hosted app from day one to run cleanly in a one-tenant container** so Cloud isn't a rewrite.
