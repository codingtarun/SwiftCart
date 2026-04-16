<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin') ?> — SwiftCart</title>
    <link rel="icon" type="image/png" href="/assets/images/brand/swiftcart-icon-32.png">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <!--
        Restore theme before first paint — prevents a white flash when dark mode is saved.
        Inline because the external JS loads at end of body (too late).
    -->
    <script>
        (function() {
            var t = localStorage.getItem('sc-theme');
            if (t) document.documentElement.dataset.theme = t;
        })();
    </script>
</head>
<body>

<div class="sc-admin">

    <!-- ── TOPBAR ──────────────────────────────────────────── -->
    <header class="sc-topbar">
        <div class="sc-topbar__left">

            <!-- Hamburger / menu trigger -->
            <button class="sc-menu-btn" id="sc-menu-btn" aria-label="Open navigation" aria-expanded="false" aria-controls="sc-nav-popover">
                <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M2 4h11M2 7.5h11M2 11h11"/>
                </svg>
            </button>

            <!-- Logo -->
            <a href="/admin" class="sc-topbar__logo" aria-label="SwiftCart Admin">
                <img
                    src="/assets/images/brand/swiftcart-wordmark.svg"
                    alt="SwiftCart"
                    width="120"
                    height="24"
                    class="sc-topbar__logo-img"
                >
            </a>

            <!-- Section name + submenu tabs — inline in the topbar -->
            <div class="sc-topbar__subnav">
                <span class="sc-topbar__section"><?= e($activeSection['label']) ?></span>
                <?php foreach ($sectionViews as $viewKey => $viewLabel): ?>
                <a href="/admin?page=<?= e($activePage) ?>&view=<?= e($viewKey) ?>"
                   class="sc-subnav-item <?= ($activeView === $viewKey) ? 'is-active' : '' ?>">
                    <?= e($viewLabel) ?>
                </a>
                <?php endforeach ?>
            </div>

        </div>
        <div class="sc-topbar__right">

            <!-- Dark / light mode toggle -->
            <button class="sc-theme-toggle" id="sc-theme-toggle" aria-label="Toggle dark mode">
                <!-- Moon — shown in light mode -->
                <svg class="icon-moon" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M7.5 1.5A6 6 0 1 0 13 9a4.5 4.5 0 0 1-5.5-5.5z"/>
                </svg>
                <!-- Sun — shown in dark mode -->
                <svg class="icon-sun" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="7.5" cy="7.5" r="2.5"/>
                    <path d="M7.5 1v1.5M7.5 12.5V14M1 7.5h1.5M12.5 7.5H14M3.05 3.05l1.06 1.06M10.9 10.9l1.06 1.06M3.05 11.95l1.06-1.06M10.9 4.1l1.06-1.06"/>
                </svg>
            </button>

            <!-- Logged-in user -->
            <div class="sc-topbar__user">
                <span class="sc-avatar"><?= e(strtoupper(substr($adminUser['name'] ?? 'A', 0, 2))) ?></span>
                <span class="sc-topbar__username"><?= e($adminUser['name'] ?? 'Admin') ?></span>

                <a href="/admin?action=logout" class="sc-btn--logout">
                    <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M5 7.5h8M11 5.5l2 2-2 2"/>
                        <path d="M9 4V2H1v11h8v-2"/>
                    </svg>
                    Logout
                </a>
            </div>

        </div>
    </header>

    <!-- ── NAVIGATION POPOVER ─────────────────────────────── -->

    <!--
        Backdrop — covers the whole screen behind the popover.
        Clicking it closes the nav without clicking a link.
        z-index 150, sits between topbar (100) and popover (200).
    -->
    <div class="sc-nav-backdrop" id="sc-nav-backdrop" aria-hidden="true"></div>

    <!--
        The popover itself — fixed positioned, slides in below the topbar.
        Starts hidden (opacity:0, pointer-events:none).
        JS adds .is-open to show it.
    -->
    <nav class="sc-nav-popover" id="sc-nav-popover" aria-label="Admin navigation">

        <!-- Search bar -->
        <div class="sc-nav-popover__search">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="6.5" cy="6.5" r="4.5"/>
                <path d="M10 10l3.5 3.5"/>
            </svg>
            <input type="text" id="sc-nav-search" placeholder="Search menu…" autocomplete="off">
        </div>

        <!-- Grid of nav items — built from $navStructure -->
        <div class="sc-nav-grid" id="sc-nav-grid">

            <?php foreach ($navStructure as $pageKey => $section):
                $href    = ($pageKey === 'dashboard') ? '/admin' : '/admin?page=' . $pageKey;
                $isActive = ($activePage === $pageKey);
            ?>
            <a href="<?= e($href) ?>"
               class="sc-nav-item <?= $isActive ? 'is-active' : '' ?>"
               data-label="<?= e($section['label']) ?>">
                <span class="sc-nav-item__icon-wrap">
                    <svg class="sc-nav-item__icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                        <?= $section['icon'] ?>
                    </svg>
                </span>
                <?= e($section['label']) ?>
            </a>
            <?php endforeach ?>

        </div>

    </nav>

    <!-- ── CONTENT ─────────────────────────────────────────── -->
    <main class="sc-admin__content">
        <?= $content ?>
    </main>

    <!-- ── FOOTER ────────────────────────────────────────── -->
    <footer class="sc-footer">
        <div class="sc-footer__inner">

            <div class="sc-footer__left">
                <img
                    src="/assets/images/brand/swiftcart-icon.svg"
                    alt="SwiftCart"
                    width="16"
                    height="16"
                    class="sc-footer__icon"
                >
                <span>
                    &copy; <?= date('Y') ?>
                    <strong><?= e(\Core\Config::get('store.name', 'SwiftCart')) ?></strong>.
                    All rights reserved.
                </span>
            </div>

            <div class="sc-footer__center">
                Powered by
                <a href="https://github.com/swiftcart" target="_blank" rel="noopener" class="sc-footer__link">
                    SwiftCart
                </a>
                &mdash; Open source eCommerce for small business.
            </div>

            <div class="sc-footer__right">
                <a href="/admin?page=settings" class="sc-footer__link">Settings</a>
                <a href="#" class="sc-footer__link">Documentation</a>
                <a href="#" class="sc-footer__link">Support</a>
                <span class="sc-footer__version">v1.0.0</span>
            </div>

        </div>
    </footer>

</div>

<script src="/assets/js/admin.js"></script>
</body>
</html>
