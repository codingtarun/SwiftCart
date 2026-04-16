<?php
declare(strict_types=1);

/**
 * SwiftCart — Front Controller
 *
 * Every HTTP request enters here. No business logic lives here.
 * This file only does two things: defines ROOT, then hands off to bootstrap.
 */

// __DIR__      → the directory of THIS file  → e.g. /var/www/swiftcart/public
// dirname()    → goes one level UP           → e.g. /var/www/swiftcart
// So ROOT always points to the project root, no matter what server this runs on.
// Never hardcode a path like '/var/www/swiftcart' — it breaks on every other machine.
define('ROOT', dirname(__DIR__));


// Boot the environment (constants, autoloader, helpers, error handler)
require_once ROOT . '/core/bootstrap.php';

// Run the storefront application
(new \Core\App())->run();
