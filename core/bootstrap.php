<?php
declare(strict_types=1);

/**
 * SwiftCart Bootstrap
 *
 * Boots the application in strict sequence.
 * Order is not arbitrary — each step depends on the one before it.
 *
 *   1. Path constants  — everything else needs to know WHERE files are
 *   2. Autoloader      — everything else needs classes to load automatically
 *
 * (Future sessions will add: Config, ErrorHandler, App)
 */


// ── 1. PATH CONSTANTS ────────────────────────────────────────────────────────
//
// ROOT is already defined in public/index.php before this file is required.
// We define the remaining paths here so any file in the project can use
// CORE, APP, CONFIG etc. without repeating ROOT . '/core' everywhere.
//
// Why constants and not variables?
// Constants are global by nature — no need to pass them around or use "global".
// They also cannot be accidentally overwritten later in the request lifecycle.

define('CORE', ROOT . '/core');
define('APP', ROOT . '/app');
define('CONFIG', ROOT . '/config');
define('STORAGE', ROOT . '/storage');
define('THEMES', ROOT . '/themes');


// ── 2. AUTOLOADER ────────────────────────────────────────────────────────────
//
// This is the ONLY file we will ever manually require in SwiftCart.
// After Autoloader::register() runs, every other class loads itself
// automatically when first used — no require_once chains anywhere.
//
// Why require this one manually?
// Because the autoloader IS the thing that makes automatic loading work.
// It can't load itself — someone has to open the door first.

require_once CORE . '/Autoloader.php';

\Core\Autoloader::register();


// ── 3. HELPERS ───────────────────────────────────────────────────────────────
//
// Global functions loaded once here — available in every file for the rest of
// the request. These cannot use the autoloader (they're functions, not classes)
// so we require the file manually, just like Autoloader.php above.

require_once CORE . '/helpers.php';


// ── 4. ERROR HANDLER ─────────────────────────────────────────────────────────
//
// Registered next so any error in Config loading or App startup is caught cleanly.
// Must come after helpers (uses dd() in debug mode) and after autoloader.

\Core\ErrorHandler::register();


// ── 5. RUN ───────────────────────────────────────────────────────────────────
//
// Bootstrap only sets up the environment. The entry point decides what runs.
// public/index.php   → storefront router
// admin/index.php    → admin panel
//
// App::run() is called by the entry point, not here.
