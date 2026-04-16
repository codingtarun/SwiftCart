# SwiftCart Theme & Plugin System

## Theme System

### How template resolution works

```
View::render('pages/product')
  │
  ├─ Check: themes/{activeTheme}/pages/product.php   → use if exists
  ├─ Check: themes/default/pages/product.php         → fallback
  └─ Throw RuntimeException                           → neither found
```

Child themes only need to include files they override:
```
themes/my-theme/
├── theme.json          ← required — declares parent: "default"
└── pages/
    └── product.php     ← only this page is different
```
Everything else (home, cart, header, footer etc.) falls back to default automatically.

### theme.json format
```json
{
    "name":        "My Custom Theme",
    "version":     "1.0.0",
    "author":      "Developer Name",
    "description": "A custom theme for SwiftCart",
    "parent":      "default",
    "supports": ["cart-drawer", "live-search", "product-gallery"]
}
```

### Hook points in layout (for plugins to inject)

```
swiftcart_head          → inside <head>, after theme CSS
swiftcart_body_open     → just after <body>
swiftcart_before_header → before <header>
swiftcart_after_header  → after <header>
swiftcart_before_main   → before <main>
swiftcart_after_main    → after </main>
swiftcart_before_footer → before <footer>
swiftcart_after_footer  → after </footer>
swiftcart_footer        → before </body>, after theme JS
```

### Hook points in product page

```
swiftcart_before_product_title
swiftcart_after_product_title
swiftcart_before_product_price
swiftcart_after_product_price
swiftcart_before_add_to_cart
swiftcart_after_add_to_cart
swiftcart_product_description_tabs  ← filter to add tabs
```

---

## Plugin System

### Plugin folder structure
```
plugins/my-plugin/
├── plugin.json     ← manifest (required)
├── plugin.php      ← registers hooks (required)
└── MyPlugin.php    ← main class (recommended)
```

### plugin.json format
```json
{
    "name":        "Stripe Gateway",
    "slug":        "stripe-gateway",
    "version":     "1.0.0",
    "author":      "SwiftCart",
    "description": "Accept payments via Stripe",
    "requires":    "1.0.0",
    "hooks": ["swiftcart_payment_gateways", "swiftcart_checkout_scripts"]
}
```

### plugin.php — register hooks here
```php
<?php
// plugins/stripe-gateway/plugin.php
// This file is auto-loaded by the plugin system on boot

use App\Hooks\HookManager;

// Register a payment gateway
add_action('swiftcart_payment_gateways', function(array $gateways): array {
    $gateways['stripe'] = new StripeGateway(config('stripe.secret_key'));
    return $gateways;
});

// Enqueue Stripe.js only on checkout page
add_action('swiftcart_checkout_scripts', function(): void {
    echo '<script src="https://js.stripe.com/v3/"></script>';
});
```

### How plugins are loaded (HookManager boot sequence)
```php
// In core/bootstrap.php (after Config::load):
foreach (glob(ROOT . '/plugins/*/plugin.json') as $manifest) {
    $pluginDir  = dirname($manifest);
    $pluginFile = $pluginDir . '/plugin.php';
    if (file_exists($pluginFile)) {
        require_once $pluginFile;
    }
}
```

### Built-in hook functions (global — available everywhere)
```php
// Register an action
add_action(string $hook, callable $callback, int $priority = 10): void

// Fire an action
do_action(string $hook, mixed ...$args): void

// Register a filter
add_filter(string $hook, callable $callback, int $priority = 10): void

// Apply a filter (returns modified value)
apply_filter(string $hook, mixed $value, mixed ...$args): mixed
```

### PaymentInterface — all payment plugins must implement
```php
interface PaymentInterface {
    public function charge(float $amount, array $orderData): array;
    // returns ['success' => true/false, 'transaction_id' => '...', 'error' => '...']

    public function refund(string $transactionId, float $amount): bool;

    public function getLabel(): string;       // "Pay with Stripe"
    public function getIcon(): string;        // URL to payment logo
    public function renderForm(): string;     // HTML for checkout payment form
}
```
