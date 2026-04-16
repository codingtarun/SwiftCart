<?php
/**
 * Generic page dispatcher.
 *
 * Include this at the top of any page file.
 * It looks for views/pages/{$activePage}/{$activeView}.php.
 * If the sub-view doesn't exist it shows the placeholder.
 *
 * Usage in e.g. orders.php:
 *   require __DIR__ . '/../partials/page-dispatcher.php';
 */

$subView = __DIR__ . '/../pages/' . $activePage . '/' . basename($activeView) . '.php';

if (file_exists($subView)) {
    require $subView;
} else {
    require __DIR__ . '/../partials/placeholder.php';
}
