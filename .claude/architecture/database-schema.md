# SwiftCart Database Schema

## Database: MySQL 8.0+ / MariaDB 10.6+
## Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
## Engine: InnoDB (all tables)

---

## Core Tables

### users
```sql
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(191) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,          -- bcrypt hash
    phone         VARCHAR(20),
    role          ENUM('customer','admin') DEFAULT 'customer',
    is_active     TINYINT(1) DEFAULT 1,
    email_verified_at TIMESTAMP NULL,
    remember_token    VARCHAR(100) NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role  (role)
);
```

### categories
```sql
CREATE TABLE categories (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id     INT UNSIGNED NULL,              -- for nested categories
    name          VARCHAR(100) NOT NULL,
    slug          VARCHAR(120) NOT NULL UNIQUE,
    description   TEXT,
    image         VARCHAR(255),
    sort_order    INT DEFAULT 0,
    is_active     TINYINT(1) DEFAULT 1,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_slug      (slug),
    INDEX idx_parent    (parent_id),
    INDEX idx_active    (is_active)
);
```

### products
```sql
CREATE TABLE products (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id   INT UNSIGNED,
    name          VARCHAR(255) NOT NULL,
    slug          VARCHAR(280) NOT NULL UNIQUE,
    description   TEXT,
    short_desc    VARCHAR(500),
    price         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    compare_price DECIMAL(10,2),                 -- original price (for "was" labels)
    cost_price    DECIMAL(10,2),                 -- internal cost (not shown to customers)
    sku           VARCHAR(100) UNIQUE,
    stock         INT DEFAULT 0,
    low_stock_at  INT DEFAULT 5,                 -- triggers low stock alert
    weight        DECIMAL(8,2),                  -- kg, for shipping
    image         VARCHAR(255),                  -- main image
    images        JSON,                          -- additional images array
    is_featured   TINYINT(1) DEFAULT 0,
    status        ENUM('active','inactive','draft') DEFAULT 'draft',
    sort_order    INT DEFAULT 0,
    meta_title    VARCHAR(255),
    meta_desc     VARCHAR(500),
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_slug      (slug),
    INDEX idx_status    (status),
    INDEX idx_featured  (is_featured),
    INDEX idx_category  (category_id),
    FULLTEXT idx_search (name, description, short_desc)
);
```

### product_variants
```sql
CREATE TABLE product_variants (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id  INT UNSIGNED NOT NULL,
    name        VARCHAR(100) NOT NULL,   -- "Size: Large / Colour: Blue"
    sku         VARCHAR(100),
    price       DECIMAL(10,2),          -- NULL = use product price
    stock       INT DEFAULT 0,
    image       VARCHAR(255),
    sort_order  INT DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product (product_id)
);
```

### orders
```sql
CREATE TABLE orders (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NULL,             -- NULL for guest checkout
    order_number    VARCHAR(20) NOT NULL UNIQUE,   -- SC-2024-00001
    status          ENUM('pending','confirmed','processing','shipped','delivered','cancelled','refunded') DEFAULT 'pending',
    subtotal        DECIMAL(10,2) NOT NULL,
    discount        DECIMAL(10,2) DEFAULT 0.00,
    shipping_cost   DECIMAL(10,2) DEFAULT 0.00,
    tax             DECIMAL(10,2) DEFAULT 0.00,
    total           DECIMAL(10,2) NOT NULL,
    coupon_code     VARCHAR(50),
    currency        CHAR(3) DEFAULT 'USD',
    payment_method  VARCHAR(50),
    payment_status  ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    payment_ref     VARCHAR(255),                  -- Stripe/PayPal transaction ID
    -- Shipping address (denormalised for order history accuracy)
    ship_name       VARCHAR(100),
    ship_email      VARCHAR(191),
    ship_phone      VARCHAR(20),
    ship_address1   VARCHAR(255),
    ship_address2   VARCHAR(255),
    ship_city       VARCHAR(100),
    ship_state      VARCHAR(100),
    ship_zip        VARCHAR(20),
    ship_country    CHAR(2),
    notes           TEXT,
    shipped_at      TIMESTAMP NULL,
    delivered_at    TIMESTAMP NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status        (status),
    INDEX idx_user          (user_id),
    INDEX idx_order_number  (order_number),
    INDEX idx_payment_status(payment_status)
);
```

### order_items
```sql
CREATE TABLE order_items (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id    INT UNSIGNED NOT NULL,
    product_id  INT UNSIGNED,
    variant_id  INT UNSIGNED NULL,
    name        VARCHAR(255) NOT NULL,   -- snapshot at time of order
    variant     VARCHAR(100),            -- "Size: L, Colour: Blue"
    sku         VARCHAR(100),
    price       DECIMAL(10,2) NOT NULL,  -- price at time of purchase
    qty         INT NOT NULL DEFAULT 1,
    subtotal    DECIMAL(10,2) NOT NULL,
    image       VARCHAR(255),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id)   REFERENCES orders(id)           ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)          ON DELETE SET NULL,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id)  ON DELETE SET NULL,
    INDEX idx_order   (order_id),
    INDEX idx_product (product_id)
);
```

### cart
```sql
CREATE TABLE cart (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NULL,       -- NULL for guest (uses session)
    session_id  VARCHAR(128),            -- PHP session ID for guests
    product_id  INT UNSIGNED NOT NULL,
    variant_id  INT UNSIGNED NULL,
    qty         INT NOT NULL DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)   REFERENCES users(id)            ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)         ON DELETE CASCADE,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE CASCADE,
    INDEX idx_user    (user_id),
    INDEX idx_session (session_id)
);
```

### coupons
```sql
CREATE TABLE coupons (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code            VARCHAR(50) NOT NULL UNIQUE,
    type            ENUM('percent','fixed') NOT NULL,
    value           DECIMAL(10,2) NOT NULL,        -- 20 = 20% or $20
    min_order       DECIMAL(10,2) DEFAULT 0.00,    -- minimum order to apply
    max_uses        INT NULL,                       -- NULL = unlimited
    used_count      INT DEFAULT 0,
    is_single_use   TINYINT(1) DEFAULT 0,          -- one per customer
    expires_at      TIMESTAMP NULL,
    is_active       TINYINT(1) DEFAULT 1,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code   (code),
    INDEX idx_active (is_active)
);
```

### settings
```sql
CREATE TABLE settings (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    key         VARCHAR(100) NOT NULL UNIQUE,
    value       TEXT,
    autoload    TINYINT(1) DEFAULT 1,    -- load on every request?
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key      (key),
    INDEX idx_autoload (autoload)
);
```

### reviews
```sql
CREATE TABLE reviews (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id  INT UNSIGNED NOT NULL,
    user_id     INT UNSIGNED NULL,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(191),
    rating      TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    title       VARCHAR(255),
    body        TEXT,
    status      ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE SET NULL,
    INDEX idx_product (product_id),
    INDEX idx_status  (status)
);
```

### addresses
```sql
CREATE TABLE addresses (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    label       VARCHAR(50) DEFAULT 'Home',   -- Home, Work, etc.
    name        VARCHAR(100) NOT NULL,
    phone       VARCHAR(20),
    address1    VARCHAR(255) NOT NULL,
    address2    VARCHAR(255),
    city        VARCHAR(100) NOT NULL,
    state       VARCHAR(100),
    zip         VARCHAR(20),
    country     CHAR(2) DEFAULT 'IN',
    is_default  TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id)
);
```

---

## Migration Naming Convention

```
database/migrations/
├── 001_create_users_table.php
├── 002_create_categories_table.php
├── 003_create_products_table.php
├── 004_create_product_variants_table.php
├── 005_create_orders_table.php
├── 006_create_order_items_table.php
├── 007_create_cart_table.php
├── 008_create_coupons_table.php
├── 009_create_settings_table.php
├── 010_create_reviews_table.php
└── 011_create_addresses_table.php
```

Each migration file returns an array:
```php
<?php
return [
    'up'   => "CREATE TABLE ...",
    'down' => "DROP TABLE IF EXISTS ...",
];
```
