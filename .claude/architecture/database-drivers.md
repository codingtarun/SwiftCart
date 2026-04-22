# SwiftCart Database Drivers — Architecture

SwiftCart ships with **MySQL / MariaDB as the default driver** and **SQLite as an optional driver**. Both sit behind one `BaseModel` abstraction so models, controllers, and plugins never see driver-specific SQL.

Rule source of truth: `.claude/rules/performance-rules.md` → "Database strategy".

---

## Why two drivers

| Driver | Best for | Avoid when |
|---|---|---|
| **MySQL / MariaDB** | every production storefront | — |
| **SQLite** | local dev, CI, hobby stores, admin metadata | any store with concurrent checkouts beyond hobby scale |

The **SQLite viability cutoff** is defined in `performance-rules.md`. The installer shows it and defaults to MySQL.

Both drivers use **PDO**. No other DB extension is allowed.

---

## Configuration

`config/database.php`:

```php
return [
    'default' => 'mysql',  // 'mysql' | 'sqlite'

    'connections' => [
        'mysql' => [
            'driver'    => 'mysql',
            'host'      => '127.0.0.1',
            'port'      => 3306,
            'database'  => 'swiftcart',
            'username'  => 'root',
            'password'  => '',
            'charset'   => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix'    => '',
        ],
        'sqlite' => [
            'driver'   => 'sqlite',
            'database' => ROOT . '/storage/database/swiftcart.sqlite',
            'journal'  => 'WAL',         // required — see below
            'foreign_keys' => true,
        ],
    ],
];
```

The installer writes this file after the user picks a driver.

---

## The abstraction — what `BaseModel` guarantees

Any SQL written in models uses only features supported by **both** drivers. The abstraction handles the rest.

### Portable features (fine to use)

- Standard SQL: `SELECT`, `INSERT`, `UPDATE`, `DELETE`, `JOIN`, `GROUP BY`, `HAVING`, `ORDER BY`, `LIMIT`.
- Parameterised queries via PDO placeholders.
- Transactions via `$this->db()->beginTransaction()`.
- `LIKE` with `%` wildcards.
- `COUNT`, `SUM`, `AVG`, `MAX`, `MIN`.
- ISO-8601 date strings (`YYYY-MM-DD HH:MM:SS`) — both drivers handle them as text.

### Banned (driver-specific)

- ❌ Backtick identifiers (`\`column\``) — MySQL-only. Use no quoting, or `"column"` for SQL-92.
- ❌ `ON DUPLICATE KEY UPDATE` — MySQL-only.
- ❌ `REPLACE INTO` — MySQL extension.
- ❌ `RETURNING` — Postgres/SQLite only, not MySQL 8 (added in 8.0 but unreliable).
- ❌ `CREATE TABLE IF NOT EXISTS` at runtime. Schema is migration-only.
- ❌ `MATCH(...) AGAINST(...)` in models — only via the `Search` service, which has driver-specific implementations.

### Idiom replacements

| Instead of (MySQL-ism) | Use |
|---|---|
| `ON DUPLICATE KEY UPDATE` | `SELECT`-then-`UPDATE`-or-`INSERT` in a transaction |
| `REPLACE INTO` | `DELETE` + `INSERT` in a transaction |
| `GROUP_CONCAT` | Fetch rows and concat in PHP |
| `NOW()` | `date('Y-m-d H:i:s')` in PHP |
| `LIMIT x, y` (MySQL style) | `LIMIT y OFFSET x` (portable) |

---

## `BaseModel::db()` — the connection factory

```php
abstract class BaseModel
{
    private static ?PDO $pdo = null;

    public static function db(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $config = config('database.connections.' . config('database.default'));

        self::$pdo = match ($config['driver']) {
            'mysql'  => self::connectMysql($config),
            'sqlite' => self::connectSqlite($config),
        };

        return self::$pdo;
    }

    private static function connectMysql(array $c): PDO
    {
        $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset={$c['charset']}";
        $pdo = new PDO($dsn, $c['username'], $c['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            // No PDO::ATTR_PERSISTENT — see performance-rules.md
        ]);
        return $pdo;
    }

    private static function connectSqlite(array $c): PDO
    {
        $pdo = new PDO('sqlite:' . $c['database'], null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        // CRITICAL for concurrency: WAL mode lets readers not block writers
        $pdo->exec('PRAGMA journal_mode = WAL');
        $pdo->exec('PRAGMA synchronous = NORMAL');   // faster, still safe with WAL
        $pdo->exec('PRAGMA busy_timeout = 5000');    // wait 5s before "database is locked"
        $pdo->exec('PRAGMA cache_size = -20000');    // 20MB page cache
        $pdo->exec('PRAGMA temp_store = MEMORY');
        $pdo->exec('PRAGMA foreign_keys = ON');

        return $pdo;
    }
}
```

---

## Migrations

One migration file per schema change, numbered and timestamped:

```
database/migrations/
├── 0001_2026_01_01_create_products.php
├── 0002_2026_01_01_create_categories.php
└── ...
```

Each migration exports **two closures** and uses **driver-aware types** via a tiny `Schema` helper:

```php
return [
    'up' => function (PDO $db, string $driver): void {
        $db->exec(Schema::table('products', [
            Schema::id(),
            Schema::string('slug', 160)->unique(),
            Schema::string('name', 255),
            Schema::decimal('price', 10, 2),
            Schema::integer('stock')->default(0),
            Schema::timestamps(),
        ]));
    },
    'down' => function (PDO $db, string $driver): void {
        $db->exec('DROP TABLE products');
    },
];
```

`Schema` emits MySQL or SQLite DDL based on `$driver`. Models themselves never see DDL.

Migrations are run via CLI (`php scripts/migrate.php`) or the installer — **never** at request time.

---

## Sessions

- File sessions are the default. Fine up to several hundred concurrent users on shared hosting.
- DB sessions are an optional service (`SessionDbHandler`) configurable via `config/app.php` → `session_driver = 'database'`. Only switch if the host's `/tmp` is slow or shared.
- Session table (when used) is the same schema under both drivers.

---

## Search

Search is the one place where driver-specific SQL is acceptable — hidden inside `SearchService`:

```php
class SearchService
{
    public function products(string $query, int $limit = 20): array
    {
        $driver = config('database.connections.' . config('database.default') . '.driver');
        return match ($driver) {
            'mysql'  => $this->searchMysql($query, $limit),
            'sqlite' => $this->searchSqlite($query, $limit),
        };
    }

    // MySQL: FULLTEXT on a products_search table
    // SQLite: FTS5 virtual table
}
```

Migrations create the appropriate search table per driver. Product save/update events keep the search index in sync.

---

## Backups

### MySQL
Bundled `scripts/backup.php` runs `mysqldump` if available in PATH, falls back to PDO-iterated SQL export. Writes gzipped SQL to `storage/backups/`.

### SQLite
One file copy. The backup script uses SQLite's online backup API via PDO for a consistent snapshot while the site is live:

```php
$dst = new PDO('sqlite:' . $backupPath);
$dst->exec("ATTACH DATABASE '" . $sourcePath . "' AS src");
$dst->exec("SELECT sqlcipher_export('main') FROM src"); // or row-by-row copy
```

---

## Installer driver selection

The installer shows a driver chooser with honest copy:

> **MySQL / MariaDB (recommended)** — the safe default for any store that will take real orders. Works on every shared host in India.
>
> **SQLite (lightweight)** — zero setup, one file on disk. Great for testing SwiftCart, or for a personal hobby shop (< 5,000 products, < 50 orders/day, one admin at a time). Not recommended if you'll run sales promos with many simultaneous checkouts.

If SQLite is chosen, the installer tests that the filesystem supports proper file locking (not NFS) before proceeding.

---

## Migration path SQLite → MySQL

A `scripts/migrate-sqlite-to-mysql.php` command exists so users who outgrow SQLite can move without drama:

1. Read every row from SQLite via PDO.
2. Open a MySQL connection using the same schema (run migrations fresh).
3. Insert rows in batched transactions.
4. Verify row counts per table.
5. Print: _"Migration complete. Update `config/database.php` → `default` to `mysql` and restart."_

---

## Testing invariants

Enforced by a tiny integration test runner (`scripts/test.php`, no PHPUnit):

1. Every migration runs cleanly on both MySQL and SQLite.
2. Every model query in the core runs identically against both drivers (test fixture DB).
3. No raw backticks or MySQL-isms in `app/Models/**`. Enforced by a grep-lint in `perf-check.php`.
4. SQLite connection sets WAL + busy_timeout on every connect.
5. PDO is not persistent.

---

## Anti-patterns

- ❌ Adding a new driver (Postgres, MSSQL) "because PDO supports it". Two drivers is already a cost. Scope the feature into the existing two.
- ❌ Leaking driver detection into controllers or views. Driver choice is invisible outside `BaseModel`, `Schema`, `SearchService`.
- ❌ Using SQLite in production for anything beyond the metadata DB (cache index, rate limits, logs).
- ❌ Running migrations at request time.
- ❌ `PDO::ATTR_PERSISTENT`.
