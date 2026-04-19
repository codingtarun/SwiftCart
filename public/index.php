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


// ── THEME ASSET SERVER ──────────────────────────────────────────────────────
//
// Themes store their CSS/JS/images inside themes/{name}/assets/ — outside
// the web root. This early intercept serves those files when the URL
// starts with /theme-assets/. It runs BEFORE the full app boots so it's fast.
//
// URL:  /theme-assets/css/theme.css
// File: themes/{active-theme}/assets/css/theme.css

$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);

if (str_starts_with($requestUri, '/theme-assets/')) {

    // We need Config to know the active theme — load minimal bootstrap
    if (!defined('CONFIG')) {
        define('CONFIG', ROOT . '/config');
    }
    require_once ROOT . '/core/Autoloader.php';
    \Core\Autoloader::register();

    $activeTheme = \Core\Config::get('app.theme', 'default');
    $assetPath   = substr($requestUri, strlen('/theme-assets/'));

    // Sanitise — prevent directory traversal (../ attacks)
    $assetPath = str_replace(['..', "\0"], '', $assetPath);

    $file = ROOT . '/themes/' . basename($activeTheme) . '/assets/' . $assetPath;

    if (!is_file($file)) {
        http_response_code(404);
        echo '404 — Theme asset not found';
        exit;
    }

    // Determine MIME type from extension
    $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mime = match ($ext) {
        'css'  => 'text/css; charset=utf-8',
        'js'   => 'application/javascript; charset=utf-8',
        'json' => 'application/json; charset=utf-8',
        'svg'  => 'image/svg+xml',
        'png'  => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'gif'  => 'image/gif',
        'woff2'=> 'font/woff2',
        'woff' => 'font/woff',
        'ttf'  => 'font/ttf',
        'ico'  => 'image/x-icon',
        default => 'application/octet-stream',
    };

    // Cache for 1 hour in development, longer in production
    header('Content-Type: ' . $mime);
    header('Cache-Control: public, max-age=3600');
    header('Content-Length: ' . filesize($file));

    readfile($file);
    exit;
}


// ── NORMAL APP BOOT ─────────────────────────────────────────────────────────

// Boot the environment (constants, autoloader, helpers, error handler)
require_once ROOT . '/core/bootstrap.php';

// Run the storefront application
(new \Core\App())->run();
