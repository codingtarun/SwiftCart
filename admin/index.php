<?php
declare(strict_types=1);

/**
 * SwiftCart Admin — Entry Point
 *
 * Separate from public/index.php for security isolation.
 * Loads the same bootstrap (autoloader, config, helpers, error handler)
 * then renders the admin panel.
 *
 * In production this will have its own auth check before anything renders.
 */

define('ROOT', dirname(__DIR__));

require_once ROOT . '/core/bootstrap.php';

// ── NAV STRUCTURE ─────────────────────────────────────────────────────────────
//
// Single source of truth for every section and its sub-pages.
// Each key is the ?page= value. 'views' maps ?view= to a display label.
// The first view in the array is the default when no ?view= is set.

$navStructure = [

    'dashboard' => [
        'label' => 'Dashboard',
        'icon'  => '<rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><rect x="9" y="9" width="6" height="6" rx="1"/>',
        'views' => [
            'overview'   => 'Overview',
            'live'       => 'Live View',
            'reports'    => 'Reports',
        ],
    ],

    'orders' => [
        'label' => 'Orders',
        'icon'  => '<rect x="2" y="3" width="12" height="11" rx="1"/><path d="M5 3V1M11 3V1M2 7h12"/>',
        'views' => [
            'all'       => 'All Orders',
            'pending'   => 'Pending',
            'processing'=> 'Processing',
            'shipped'   => 'Shipped',
            'completed' => 'Completed',
            'refunded'  => 'Refunded',
            'cancelled' => 'Cancelled',
            'abandoned' => 'Abandoned Carts',
        ],
    ],

    'products' => [
        'label' => 'Products',
        'icon'  => '<path d="M2 3h12v10H2z"/><path d="M5 3V1h6v2"/><path d="M8 7v4M6 9h4"/>',
        'views' => [
            'all'        => 'All Products',
            'add'        => 'Add Product',
            'categories' => 'Categories',
            'brands'     => 'Brands',
            'attributes' => 'Attributes',
            'reviews'    => 'Reviews',
            'inventory'  => 'Inventory',
            'downloads'  => 'Digital Downloads',
        ],
    ],

    'customers' => [
        'label' => 'Customers',
        'icon'  => '<circle cx="8" cy="5" r="3"/><path d="M1 14c0-3 3-5 7-5s7 2 7 5"/>',
        'views' => [
            'all'       => 'All Customers',
            'groups'    => 'Groups',
            'reviews'   => 'Reviews',
            'wishlists' => 'Wishlists',
            'blacklist' => 'Blacklist',
        ],
    ],

    'marketing' => [
        'label' => 'Marketing',
        'icon'  => '<path d="M1 8h10"/><path d="M7 4l4 4-4 4"/><circle cx="13" cy="8" r="2"/>',
        'views' => [
            'coupons'     => 'Coupons',
            'discounts'   => 'Discounts',
            'emails'      => 'Email Campaigns',
            'newsletters' => 'Newsletters',
            'affiliates'  => 'Affiliates',
            'banners'     => 'Banners',
            'seo'         => 'SEO Tools',
        ],
    ],

    'analytics' => [
        'label' => 'Analytics',
        'icon'  => '<path d="M1 12l4-4 3 3 4-5 3 3"/><path d="M1 14h14"/>',
        'views' => [
            'overview'    => 'Overview',
            'sales'       => 'Sales',
            'revenue'     => 'Revenue',
            'products'    => 'Products',
            'customers'   => 'Customers',
            'traffic'     => 'Traffic',
            'conversions' => 'Conversions',
            'tax'         => 'Tax Report',
        ],
    ],

    'catalog' => [
        'label' => 'Catalog',
        'icon'  => '<rect x="2" y="2" width="12" height="4" rx="1"/><rect x="2" y="9" width="12" height="4" rx="1"/><path d="M5 4h6M5 11h6"/>',
        'views' => [
            'pages'     => 'Pages',
            'blog'      => 'Blog Posts',
            'navigation'=> 'Navigation',
            'sliders'   => 'Sliders',
            'files'     => 'File Manager',
            'redirects' => 'URL Redirects',
        ],
    ],

    'extensions' => [
        'label' => 'Extensions',
        'icon'  => '<path d="M8 1v4h4"/><path d="M12 5H8V1"/><rect x="2" y="5" width="12" height="10" rx="1"/><path d="M5 10h6M8 8v4"/>',
        'views' => [
            'installed' => 'Installed',
            'payments'  => 'Payment Gateways',
            'shipping'  => 'Shipping Methods',
            'tax'       => 'Tax Rules',
            'social'    => 'Social Login',
        ],
    ],

    'components' => [
        'label' => 'Components',
        'icon'  => '<rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><path d="M9 12h6M12 9v6"/>',
        'views' => [
            'library' => 'UI Library',
        ],
    ],

    'settings' => [
        'label' => 'Settings',
        'icon'  => '<circle cx="8" cy="8" r="2"/><path d="M8 1v2M8 13v2M1 8h2M13 8h2M3.05 3.05l1.41 1.41M11.54 11.54l1.41 1.41M3.05 12.95l1.41-1.41M11.54 4.46l1.41-1.41"/>',
        'views' => [
            'general'       => 'General',
            'store'         => 'Store',
            'themes'        => 'Themes',
            'payment'       => 'Payment',
            'shipping'      => 'Shipping',
            'tax'           => 'Tax',
            'email'         => 'Email',
            'users'         => 'Users & Roles',
            'localisation'  => 'Localisation',
            'maintenance'   => 'Maintenance',
        ],
    ],

];

// ── RESOLVE ACTIVE SECTION & VIEW ─────────────────────────────────────────────

$activePage = $_GET['page'] ?? 'dashboard';

// Fall back to dashboard if someone requests an unknown page
if (!isset($navStructure[$activePage])) {
    $activePage = 'dashboard';
}

$activeSection = $navStructure[$activePage];
$sectionViews  = $activeSection['views'];
$defaultView   = array_key_first($sectionViews);   // first key = default
$activeView    = $_GET['view'] ?? $defaultView;

// Fall back to default view if an unknown ?view= is passed
if (!isset($sectionViews[$activeView])) {
    $activeView = $defaultView;
}

$title = $activeSection['label'];

// ── PLACEHOLDER ADMIN USER ────────────────────────────────────────────────────
// Session 7 will replace this with real session data.

$adminUser = ['name' => 'Admin'];

// ── RENDER ────────────────────────────────────────────────────────────────────

ob_start();
$viewFile = __DIR__ . '/views/pages/' . basename($activePage) . '.php';

if (!file_exists($viewFile)) {
    $viewFile = __DIR__ . '/views/pages/dashboard.php';
}

require $viewFile;
$content = ob_get_clean();

require __DIR__ . '/views/layouts/main.php';
