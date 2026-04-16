# SwiftCart Security Rules

## The 10 Non-Negotiables

Every piece of code written for SwiftCart must follow these. No exceptions.

---

### 1. Web root isolation — `public/` only
The domain points to `public/`. Config, app code, storage are never web-accessible.

```
✅ https://store.com/               → public/index.php
✅ https://store.com/assets/css/    → public/assets/css/
❌ https://store.com/config/        → BLOCKED (not in public/)
❌ https://store.com/storage/       → BLOCKED
❌ https://store.com/app/           → BLOCKED
```

**Never** create PHP files with sensitive logic inside `public/` except `index.php`.

---

### 2. Prepared statements — always, without exception

```php
// ✅ SAFE
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
$stmt->execute([':email' => $email]);

// ❌ SQL INJECTION — never do this
$result = $pdo->query("SELECT * FROM users WHERE email = '$email'");
```

---

### 3. Output escaping — every echo in templates

```php
// ✅ Safe
<?= e($product->name) ?>
<?= e($user->email) ?>

// ❌ XSS vulnerability
<?= $product->name ?>
<?php echo $_GET['search']; ?>
```

The `e()` function is defined in `core/helpers.php`:
```php
function e(mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
```

---

### 4. CSRF on all POST routes

All POST routes must use `CsrfMiddleware`:
```php
$router->post('/checkout', 'CheckoutController@process', ['CsrfMiddleware']);
```

Forms include the token:
```php
<input type="hidden" name="_csrf" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
```

JS Fetch includes the token:
```js
headers: { 'X-CSRF-Token': SwiftCart.csrf() }
```

---

### 5. Rate limiting on sensitive routes

Apply `RateLimitMiddleware` to:
- Login: `POST /login`
- Register: `POST /register`
- Password reset: `POST /forgot-password`
- All API endpoints: `/api/*`

---

### 6. bcrypt passwords — cost 12

```php
// Register
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// Login
if (!password_verify($input, $storedHash)) {
    // Add a small delay to slow brute force
    usleep(random_int(100000, 300000));
    $this->error('Invalid credentials', 401);
    return;
}
```

**Never store**: plain text, MD5, SHA1, SHA256 passwords.

---

### 7. File uploads — validate MIME, sanitise filename

```php
$allowed  = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
$maxBytes = 5 * 1024 * 1024; // 5MB

// Check real MIME type (not just extension)
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $_FILES['image']['tmp_name']);

if (!in_array($mime, $allowed, true)) {
    $this->error('Invalid file type');
    return;
}

if ($_FILES['image']['size'] > $maxBytes) {
    $this->error('File too large (max 5MB)');
    return;
}

// Generate safe filename — never use original
$ext      = match($mime) {
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
};
$filename = bin2hex(random_bytes(16)) . '.' . $ext;
$dest     = STORAGE . '/uploads/products/' . $filename;

move_uploaded_file($_FILES['image']['tmp_name'], $dest);
```

---

### 8. Session security

```php
// Session config in bootstrap.php — set BEFORE session_start()
ini_set('session.cookie_httponly', 1);  // JS can't read the cookie
ini_set('session.cookie_secure',   1);  // HTTPS only (in production)
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);

session_start();

// Regenerate ID on login to prevent session fixation
session_regenerate_id(true);
$_SESSION['user_id'] = $user->id;
```

---

### 9. Security headers in `.htaccess`

```apache
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
    Header always set Permissions-Policy "geolocation=(), microphone=(), camera=()"
</IfModule>
```

---

### 10. Installer locks after setup

```php
// install/index.php — first thing, every request
if (file_exists(ROOT . '/storage/installed.lock')) {
    http_response_code(403);
    die('SwiftCart is already installed.');
}
```

After setup completes, write the lock file:
```php
file_put_contents(ROOT . '/storage/installed.lock', date('Y-m-d H:i:s'));
```

---

## Config File Security

`config/` is **git-ignored**. Always.

```gitignore
# .gitignore
/config/database.php
/config/mail.php
/storage/
/install/assets/
```

Provide `config/database.example.php` with dummy values as a template.

---

## Admin Panel Security

- Admin routes require `AdminAuthMiddleware` on every route
- Admin session is separate from customer session (`$_SESSION['admin_id']`)
- Admin login has a separate rate limiter (3 attempts → 15 min lockout)
- All admin POST actions require CSRF token
- Admin URL can be changed from `/admin` to a custom slug via config
