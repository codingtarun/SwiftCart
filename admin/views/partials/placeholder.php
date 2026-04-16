<?php
/**
 * Placeholder — shown when a sub-view page hasn't been built yet.
 * Reads $activeSection['label'] and $sectionViews[$activeView]
 * from the outer scope (set by admin/index.php).
 */

$sectionLabel = $activeSection['label']       ?? 'Section';
$viewLabel    = $sectionViews[$activeView]    ?? ucfirst($activeView);

// Map section → what it will eventually do
$descriptions = [
    'Orders'      => 'Manage customer orders, track fulfilment, handle returns and refunds.',
    'Products'    => 'Add and manage products, categories, inventory levels, and digital downloads.',
    'Customers'   => 'View customer profiles, purchase history, groups, and reviews.',
    'Marketing'   => 'Create coupons, discount rules, email campaigns, and track affiliate performance.',
    'Analytics'   => 'Track revenue, traffic, conversions, and product performance with detailed reports.',
    'Catalog'     => 'Manage store pages, blog posts, navigation menus, banners, and file uploads.',
    'Extensions'  => 'Install and configure payment gateways, shipping methods, and third-party plugins.',
    'Settings'    => 'Configure store settings, payment options, shipping rules, and system preferences.',
];

$desc = $descriptions[$sectionLabel] ?? 'This section is under development.';

// Icon paths per section
$icons = [
    'Orders'     => '<rect x="2" y="3" width="12" height="11" rx="1"/><path d="M5 3V1M11 3V1M2 7h12"/>',
    'Products'   => '<path d="M2 3h12v10H2z"/><path d="M5 3V1h6v2"/>',
    'Customers'  => '<circle cx="8" cy="5" r="3"/><path d="M1 14c0-3 3-5 7-5s7 2 7 5"/>',
    'Marketing'  => '<path d="M1 8h10"/><path d="M7 4l4 4-4 4"/><circle cx="13" cy="8" r="2"/>',
    'Analytics'  => '<path d="M1 12l4-4 3 3 4-5 3 3"/><path d="M1 14h14"/>',
    'Catalog'    => '<rect x="2" y="2" width="12" height="4" rx="1"/><rect x="2" y="9" width="12" height="4" rx="1"/>',
    'Extensions' => '<rect x="2" y="5" width="12" height="10" rx="1"/><path d="M5 10h6M8 8v4"/>',
    'Settings'   => '<circle cx="8" cy="8" r="2"/><path d="M8 1v2M8 13v2M1 8h2M13 8h2"/>',
];

$icon = $icons[$sectionLabel] ?? '<rect x="1" y="1" width="14" height="14" rx="2"/>';
?>

<div class="sc-placeholder">

    <div class="sc-placeholder__icon">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2">
            <?= $icon ?>
        </svg>
    </div>

    <div class="sc-placeholder__label"><?= e($sectionLabel) ?></div>
    <div class="sc-placeholder__title"><?= e($viewLabel) ?></div>
    <p class="sc-placeholder__desc"><?= e($desc) ?></p>

    <div class="sc-placeholder__badge">
        <svg width="13" height="13" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="7.5" cy="7.5" r="6.5"/>
            <path d="M7.5 5v1M7.5 7.5v3"/>
        </svg>
        Coming in a future session
    </div>

</div>
