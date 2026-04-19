<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Request;
use Core\Response;

/**
 * AdminController — loads the self-contained admin panel.
 *
 * The admin panel lives in /admin/ with its own layout, nav,
 * and page-dispatch logic (?page= / ?view= query params).
 *
 * When accessed via /admin, bootstrap is already loaded by
 * public/index.php so we skip the admin's own define(ROOT)
 * and require(bootstrap) lines and run only the view logic.
 */
class AdminController extends BaseController
{
    /**
     * Admin login page — standalone (no sidebar/topbar).
     */
    public function login(Request $request, Response $response): void
    {
        $adminDir = ROOT . '/admin';

        ob_start();
        require $adminDir . '/views/pages/login.php';
        $content = ob_get_clean();

        require $adminDir . '/views/layouts/login.php';
    }

    /**
     * Handle admin login POST — stub for now, redirects to dashboard.
     */
    public function handleLogin(Request $request, Response $response): void
    {
        // Session 7 — real auth logic here (verify credentials, create session)
        $this->redirect(url('admin'));
    }

    /**
     * Handle admin logout — stub for now, redirects to admin login.
     */
    public function logout(Request $request, Response $response): void
    {
        // Session 7 — destroy admin session here
        $this->redirect(url('admin/login'));
    }

    /**
     * Admin dashboard and all admin pages.
     */
    public function index(Request $request, Response $response): void
    {
        $navStructure = $this->navStructure();

        $activePage = $_GET['page'] ?? 'dashboard';

        if (!isset($navStructure[$activePage])) {
            $activePage = 'dashboard';
        }

        $activeSection = $navStructure[$activePage];
        $sectionViews  = $activeSection['views'];
        $defaultView   = array_key_first($sectionViews);
        $activeView    = $_GET['view'] ?? $defaultView;

        if (!isset($sectionViews[$activeView])) {
            $activeView = $defaultView;
        }

        $title     = $activeSection['label'];
        $adminUser = ['name' => 'Admin'];

        $adminDir = ROOT . '/admin';

        ob_start();
        $viewFile = $adminDir . '/views/pages/' . basename($activePage) . '.php';

        if (!file_exists($viewFile)) {
            $viewFile = $adminDir . '/views/pages/dashboard.php';
        }

        require $viewFile;
        $content = ob_get_clean();

        require $adminDir . '/views/layouts/main.php';
    }

    private function navStructure(): array
    {
        return [
            'dashboard' => [
                'label' => 'Dashboard',
                'icon'  => '<rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><rect x="9" y="9" width="6" height="6" rx="1"/>',
                'views' => ['overview' => 'Overview', 'live' => 'Live View', 'reports' => 'Reports'],
            ],
            'orders' => [
                'label' => 'Orders',
                'icon'  => '<rect x="2" y="3" width="12" height="11" rx="1"/><path d="M5 3V1M11 3V1M2 7h12"/>',
                'views' => ['all' => 'All Orders', 'pending' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'completed' => 'Completed', 'refunded' => 'Refunded', 'cancelled' => 'Cancelled', 'abandoned' => 'Abandoned Carts'],
            ],
            'products' => [
                'label' => 'Products',
                'icon'  => '<path d="M2 3h12v10H2z"/><path d="M5 3V1h6v2"/><path d="M8 7v4M6 9h4"/>',
                'views' => ['all' => 'All Products', 'add' => 'Add Product', 'categories' => 'Categories', 'brands' => 'Brands', 'attributes' => 'Attributes', 'reviews' => 'Reviews', 'inventory' => 'Inventory', 'downloads' => 'Digital Downloads'],
            ],
            'customers' => [
                'label' => 'Customers',
                'icon'  => '<circle cx="8" cy="5" r="3"/><path d="M1 14c0-3 3-5 7-5s7 2 7 5"/>',
                'views' => ['all' => 'All Customers', 'groups' => 'Groups', 'reviews' => 'Reviews', 'wishlists' => 'Wishlists', 'blacklist' => 'Blacklist'],
            ],
            'marketing' => [
                'label' => 'Marketing',
                'icon'  => '<path d="M1 8h10"/><path d="M7 4l4 4-4 4"/><circle cx="13" cy="8" r="2"/>',
                'views' => ['coupons' => 'Coupons', 'discounts' => 'Discounts', 'emails' => 'Email Campaigns', 'newsletters' => 'Newsletters', 'affiliates' => 'Affiliates', 'banners' => 'Banners', 'seo' => 'SEO Tools'],
            ],
            'analytics' => [
                'label' => 'Analytics',
                'icon'  => '<path d="M1 12l4-4 3 3 4-5 3 3"/><path d="M1 14h14"/>',
                'views' => ['overview' => 'Overview', 'sales' => 'Sales', 'revenue' => 'Revenue', 'products' => 'Products', 'customers' => 'Customers', 'traffic' => 'Traffic', 'conversions' => 'Conversions', 'tax' => 'Tax Report'],
            ],
            'catalog' => [
                'label' => 'Catalog',
                'icon'  => '<rect x="2" y="2" width="12" height="4" rx="1"/><rect x="2" y="9" width="12" height="4" rx="1"/><path d="M5 4h6M5 11h6"/>',
                'views' => ['pages' => 'Pages', 'blog' => 'Blog Posts', 'navigation' => 'Navigation', 'sliders' => 'Sliders', 'files' => 'File Manager', 'redirects' => 'URL Redirects'],
            ],
            'extensions' => [
                'label' => 'Extensions',
                'icon'  => '<path d="M8 1v4h4"/><path d="M12 5H8V1"/><rect x="2" y="5" width="12" height="10" rx="1"/><path d="M5 10h6M8 8v4"/>',
                'views' => ['installed' => 'Installed', 'payments' => 'Payment Gateways', 'shipping' => 'Shipping Methods', 'tax' => 'Tax Rules', 'social' => 'Social Login'],
            ],
            'components' => [
                'label' => 'Components',
                'icon'  => '<rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><path d="M9 12h6M12 9v6"/>',
                'views' => ['library' => 'UI Library'],
            ],
            'settings' => [
                'label' => 'Settings',
                'icon'  => '<circle cx="8" cy="8" r="2"/><path d="M8 1v2M8 13v2M1 8h2M13 8h2M3.05 3.05l1.41 1.41M11.54 11.54l1.41 1.41M3.05 12.95l1.41-1.41M11.54 4.46l1.41-1.41"/>',
                'views' => ['general' => 'General', 'store' => 'Store', 'themes' => 'Themes', 'payment' => 'Payment', 'shipping' => 'Shipping', 'tax' => 'Tax', 'email' => 'Email', 'users' => 'Users & Roles', 'localisation' => 'Localisation', 'maintenance' => 'Maintenance'],
            ],
        ];
    }
}
