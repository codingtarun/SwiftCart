# SwiftCart Request Lifecycle

## Every HTTP request follows this exact path

```
Browser
  │
  ▼
public/.htaccess          ← rewrites all URLs to index.php
  │
  ▼
public/index.php          ← defines ROOT, APP, CORE constants
  │                          requires core/bootstrap.php
  ▼
core/bootstrap.php        ← in order:
  │                          1. Autoloader::register()
  │                          2. require helpers.php
  │                          3. Config::load(config/)
  │                          4. ErrorHandler::register()
  │                          5. App::run()
  ▼
core/App.php              ← new Request()
  │                          new Router()
  │                          require routes/web.php
  │                          require routes/api.php
  │                          Router::dispatch($request)
  ▼
core/Router.php           ← matches URI + method to a route
  │                          extracts {params} from URL
  │                          runs middleware stack
  │                          resolves Controller@method
  ▼
app/Middleware/*          ← each runs handle($request)
  │                          AuthMiddleware — check session
  │                          CsrfMiddleware — check token
  │                          RateLimitMiddleware — check rate
  │                          if any fail → Response::error() or redirect → EXIT
  ▼
app/Controllers/*         ← controller method runs
  │                          validates input
  │                          calls Model methods
  │                          calls View::render() OR Response::json()
  ▼
app/Models/*              ← queries MySQL via PDO
  │                          returns data to controller
  ▼
┌─────────────────────────────────┐
│ Two possible outputs:           │
│                                 │
│  HTML response (page load):     │  JSON response (JS Fetch):
│  core/View.php                  │  core/Response::json()
│    → resolve template file      │    → header Content-Type: json
│    → ob_start()                 │    → echo json_encode()
│    → include page template      │    → exit
│    → $content = ob_get_clean()  │
│    → include layout/main.php    │
│    → echo complete HTML         │
└─────────────────────────────────┘
  │
  ▼
Browser receives response
```

---

## Route Registration

```php
// routes/web.php
$router->get('/product/{slug}', 'ProductController@show', ['AuthMiddleware']);
//           URI pattern        Controller@method          Middleware stack
```

---

## How View::render() works

```php
// Controller calls:
$this->view('pages/product', ['product' => $product, 'pageTitle' => 'Blue Shoes']);

// View::render() does:
// 1. Resolve: themes/default/pages/product.php (or active theme override)
// 2. extract(['product' => $product, 'pageTitle' => 'Blue Shoes'])
//    → $product and $pageTitle are now available in template scope
// 3. ob_start()
// 4. include themes/default/pages/product.php
//    → template echoes its HTML, using $product and $pageTitle
// 5. $content = ob_get_clean()
//    → $content is now the full page HTML
// 6. include themes/default/layouts/main.php
//    → layout outputs <?= $content ?> in the right place
//    → layout also calls do_action('swiftcart_head') etc.
```

---

## How the JS Fetch API flow works

```
User clicks "Add to cart"
  │
  ▼
theme.js Cart.addItem(btn)
  │  reads btn.dataset.addToCart (product ID from data-* attribute)
  │  btn.disabled = true
  ▼
fetch('/api/cart/add', { method: 'POST', body: JSON, headers: {X-CSRF-Token} })
  │
  ▼
[Same lifecycle as above, but hits api.php route]
app/Controllers/Api/CartController.php → add()
  │  validates product_id
  │  Cart::addItem($userId, $productId, $qty)
  │  builds cart HTML partial
  ▼
Response::success(['cart_count' => 3, 'cart_html' => '...'])
  │  → {"success": true, "data": {"cart_count": 3, "cart_html": "..."}}
  ▼
Back in theme.js:
  Cart.updateCount(3)               → updates [data-cart-count] elements
  Cart.openDrawer(data.cart_html)   → injects HTML, adds .is-open class
  Toast.show('Added!', 'success')   → shows notification
  btn.disabled = false
```

---

## Error Flow

```
Anything throws \Throwable
  │
  ▼
ErrorHandler::handle($e)
  │  logs to storage/logs/error.log
  │  if debug=true  → show full trace (development)
  │  if debug=false → include themes/default/pages/500.php (production)
  ▼
http_response_code(500)
exit
```
