# SwiftCart PHP Rules

## Strict Standards — always apply these

```php
<?php
declare(strict_types=1);   // ALWAYS first line of every PHP file
```

### Naming Conventions

| Thing              | Convention         | Example                          |
|--------------------|-------------------|----------------------------------|
| Classes            | PascalCase         | `ProductController`, `BaseModel` |
| Methods            | camelCase          | `findBySlug()`, `getCartItems()` |
| Properties         | camelCase          | `$productId`, `$cartCount`       |
| Constants          | UPPER_SNAKE        | `define('ROOT', ...)`, `VERSION` |
| Variables          | camelCase          | `$activeTheme`, `$orderTotal`    |
| Files (classes)    | PascalCase.php     | `ProductController.php`          |
| Files (views)      | kebab-case.php     | `product-card.php`, `cart.php`   |
| Database tables    | snake_case plural  | `products`, `order_items`        |
| Database columns   | snake_case         | `created_at`, `is_featured`      |
| Config keys        | snake_case         | `store.tax_rate`, `app.debug`    |

### PHP Version Features to USE (PHP 8.2+)

```php
// Named arguments
findProduct(id: 42, withRelations: true);

// Match expression (not switch)
$label = match($status) {
    'active'   => 'In Stock',
    'inactive' => 'Out of Stock',
    default    => 'Unknown',
};

// Nullsafe operator
$city = $user?->address?->city;

// Constructor promotion
class Product {
    public function __construct(
        private readonly int $id,
        private string $name,
        private float $price = 0.0,
    ) {}
}

// Union types
function process(int|string $id): Product|null {}

// Enums for status fields
enum OrderStatus: string {
    case Pending   = 'pending';
    case Paid      = 'paid';
    case Shipped   = 'shipped';
    case Delivered = 'delivered';
    case Refunded  = 'refunded';
}

// Readonly properties
class Config {
    public readonly string $name;
}

// First class callables
$fn = strlen(...);
array_map(trim(...), $items);
```

---

## Database Rules — CRITICAL SECURITY

### ALWAYS use prepared statements

```php
// ✅ CORRECT — prepared statement
$stmt = $this->db()->prepare('SELECT * FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);

// ❌ NEVER — SQL injection vulnerability
$stmt = $this->db()->query("SELECT * FROM products WHERE id = $id");
```

### ALWAYS use BaseModel methods

```php
// ✅ Use the model layer
$product = Product::find($id);
$products = Product::featured(8);

// ❌ Don't write raw PDO in controllers
$stmt = (new PDO(...))->prepare(...);
```

### ALWAYS bind integers explicitly

```php
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':id',    $id,    PDO::PARAM_INT);
```

### Column naming in migrations

```sql
-- Every table gets these 3 columns
id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
```

---

## Controller Rules

```php
// ✅ Controllers receive Request, return view or JSON — nothing else
class ProductController extends BaseController
{
    public function show(Request $request): void
    {
        $slug    = $request->param('slug');
        $product = Product::findBySlug($slug);

        if (!$product) {
            $this->redirect(url('404'));
            return;
        }

        $this->view('pages/product', [
            'product'   => $product,
            'pageTitle' => e($product->name),
        ]);
    }
}

// ❌ Never put database queries directly in controllers
class ProductController extends BaseController
{
    public function show(Request $request): void
    {
        $db   = new PDO(...);                          // ❌ wrong layer
        $stmt = $db->query("SELECT * FROM products");  // ❌ wrong layer
    }
}
```

### API controllers always return JSON

```php
// app/Controllers/Api/CartController.php
class CartController extends BaseController
{
    public function add(Request $request): void
    {
        $data = $request->json();

        // ... business logic ...

        $this->success([
            'cart_count' => $count,
            'cart_html'  => $html,
        ], 'Item added to cart');
    }
}
```

---

## View / Template Rules

```php
// ✅ ALWAYS escape output with e()
<h1><?= e($product->name) ?></h1>
<p><?= e($product->description) ?></p>

// ❌ NEVER echo raw user data
<h1><?= $product->name ?></h1>   // XSS vulnerability

// ✅ Use helper functions in templates
<?= money($product->price) ?>           // £29.99
<?= url('product/' . $product->slug) ?> // https://store.com/product/blue-shoes
<?= asset('css/style.css') ?>           // themed asset URL

// ✅ Use partials and components
<?php partial('product-card', ['product' => $product]); ?>
<?php component('star-rating', ['rating' => $product->rating]); ?>

// ✅ Use do_action for plugin extension points
<?php do_action('swiftcart_before_product_title', $product); ?>
<h1><?= e($product->name) ?></h1>
<?php do_action('swiftcart_after_product_title', $product); ?>
```

---

## Security Rules

### CSRF — every form needs a token

```php
// In every HTML form:
<form method="POST" action="<?= url('checkout') ?>">
    <input type="hidden" name="_csrf" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
    <!-- other fields -->
</form>

// CsrfMiddleware checks this automatically on all POST routes
```

### Password hashing — always bcrypt

```php
// ✅ Hash on register
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// ✅ Verify on login
if (password_verify($input, $storedHash)) { ... }

// ❌ Never MD5, SHA1, or plain text
$hash = md5($password);  // ❌ completely insecure
```

### File uploads — validate everything

```php
// ✅ Check MIME type, not just extension
$allowed = ['image/jpeg', 'image/png', 'image/webp'];
$finfo   = finfo_open(FILEINFO_MIME_TYPE);
$mime    = finfo_file($finfo, $_FILES['image']['tmp_name']);

if (!in_array($mime, $allowed)) {
    $this->error('Invalid file type');
    return;
}

// ✅ Rename uploads — never trust original filename
$ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
$filename = bin2hex(random_bytes(16)) . '.' . strtolower($ext);
```

---

## Error Handling

```php
// ✅ Use typed exceptions
throw new \RuntimeException("Product [{$slug}] not found.");
throw new \InvalidArgumentException("Price must be positive.");

// ✅ Let ErrorHandler catch everything — don't swallow errors silently
try {
    $result = riskyOperation();
} catch (\Exception $e) {
    log_info('Operation failed', ['error' => $e->getMessage()]);
    $this->error('Something went wrong. Please try again.');
}

// ✅ Use dd() for debugging (never in production)
dd($product, $request->all());
```

---

## What NEVER to do in SwiftCart

```php
// ❌ No Composer packages
require 'vendor/autoload.php';

// ❌ No global variables
global $db;
global $config;

// ❌ No raw superglobals outside core/
$_POST['name'];   // use $request->input('name')
$_GET['page'];    // use $request->query('page')
$_SESSION['uid']; // use Session service

// ❌ No inline SQL in controllers or views
"SELECT * FROM products WHERE id = " . $id

// ❌ No die() — use ErrorHandler
die('Error');  // use throw new \RuntimeException(...)

// ❌ No var_dump in production
var_dump($data);  // use dd() and remove before commit
```
