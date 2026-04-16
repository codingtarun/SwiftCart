<?php
/**
 * Settings → Themes
 *
 * Scans the /themes directory, reads each theme.json,
 * and displays a card grid for selecting the active theme.
 *
 * Activating a theme writes the slug to config/app.php.
 * The active theme is read from Config::get('app.theme').
 */

// ── Handle activation POST ────────────────────────────────────────────────────
$flash = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['activate_theme'])) {
    $slug      = basename($_POST['activate_theme']);   // basename = no path traversal
    $themeDir  = ROOT . '/themes/' . $slug;

    if (is_dir($themeDir)) {
        // Read current app config, swap the theme key, write it back
        $configFile = CONFIG . '/app.php';
        if (file_exists($configFile)) {
            $config = require $configFile;
            $config['theme'] = $slug;

            $export = "<?php\ndeclare(strict_types=1);\n\nreturn " . var_export($config, true) . ";\n";
            file_put_contents($configFile, $export);

            // Bust Config's internal cache so the new value is visible immediately
            \Core\Config::reload();

            $flash = ['type' => 'success', 'msg' => "Theme <strong>" . e($slug) . "</strong> activated."];
        }
    } else {
        $flash = ['type' => 'danger', 'msg' => 'Theme not found.'];
    }
}

// ── Scan themes directory ─────────────────────────────────────────────────────
$activeTheme = \Core\Config::get('app.theme', 'default');
$themesDir   = ROOT . '/themes';
$themes      = [];

foreach (scandir($themesDir) as $entry) {
    if ($entry === '.' || $entry === '..') continue;
    if (!is_dir($themesDir . '/' . $entry)) continue;

    $jsonFile = $themesDir . '/' . $entry . '/theme.json';
    $meta     = file_exists($jsonFile)
        ? (json_decode(file_get_contents($jsonFile), true) ?? [])
        : [];

    $themes[] = [
        'slug'        => $entry,
        'name'        => $meta['name']        ?? ucfirst($entry),
        'description' => $meta['description'] ?? 'No description provided.',
        'version'     => $meta['version']     ?? '—',
        'author'      => $meta['author']      ?? '—',
        'tags'        => $meta['tags']        ?? [],
        'preview'     => $meta['preview']     ?? null,
    ];
}
?>

<!-- Flash message -->
<?php if ($flash): ?>
<div class="sc-alert sc-alert--<?= e($flash['type']) ?>" style="margin-bottom: var(--space-5);">
    <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
        <?php if ($flash['type'] === 'success'): ?>
            <circle cx="7.5" cy="7.5" r="6.5"/><path d="M4.5 7.5l2 2 4-4"/>
        <?php else: ?>
            <circle cx="7.5" cy="7.5" r="6.5"/><path d="M5 5l5 5M10 5l-5 5"/>
        <?php endif ?>
    </svg>
    <div class="sc-alert__body"><?= $flash['msg'] ?></div>
</div>
<?php endif ?>

<!-- Header -->
<div class="sc-section-header" style="margin-bottom: var(--space-6);">
    <div>
        <h2 style="font-size:16px; font-weight:700; margin-bottom:4px;">Themes</h2>
        <p style="font-size:13px; color:var(--text-muted);">
            Choose the storefront theme your customers will see.
            <?= count($themes) ?> theme<?= count($themes) !== 1 ? 's' : '' ?> installed.
        </p>
    </div>
</div>

<!-- Theme grid -->
<div class="sc-theme-grid">

    <?php foreach ($themes as $theme):
        $isActive = ($theme['slug'] === $activeTheme);
    ?>
    <div class="sc-theme-card <?= $isActive ? 'is-active' : '' ?>">

        <!-- Preview area -->
        <div class="sc-theme-card__preview">
            <?php if ($theme['preview']): ?>
                <img src="<?= e($theme['preview']) ?>" alt="<?= e($theme['name']) ?> preview" loading="lazy">
            <?php else: ?>
                <!-- Placeholder preview — wireframe of a storefront -->
                <svg viewBox="0 0 280 160" fill="none" xmlns="http://www.w3.org/2000/svg" class="sc-theme-card__placeholder">
                    <!-- Header bar -->
                    <rect width="280" height="160" fill="var(--bg-hover)"/>
                    <rect y="0" width="280" height="28" fill="var(--bg-active)"/>
                    <rect x="12" y="9" width="40" height="10" rx="2" fill="var(--border-strong)"/>
                    <rect x="100" y="11" width="24" height="6" rx="1" fill="var(--border)"/>
                    <rect x="130" y="11" width="24" height="6" rx="1" fill="var(--border)"/>
                    <rect x="160" y="11" width="24" height="6" rx="1" fill="var(--border)"/>
                    <rect x="228" y="8" width="40" height="12" rx="2" fill="var(--border-strong)"/>
                    <!-- Hero -->
                    <rect x="12" y="36" width="168" height="54" rx="3" fill="var(--bg-active)"/>
                    <rect x="20" y="46" width="80" height="8" rx="2" fill="var(--border-strong)"/>
                    <rect x="20" y="60" width="56" height="6" rx="1" fill="var(--border)"/>
                    <rect x="20" y="72" width="44" height="12" rx="2" fill="var(--border-strong)"/>
                    <!-- Product cards -->
                    <rect x="188" y="36" width="40" height="54" rx="3" fill="var(--bg-active)"/>
                    <rect x="188" y="68" width="40" height="22" rx="0" fill="var(--bg-hover)"/>
                    <rect x="192" y="70" width="24" height="4" rx="1" fill="var(--border)"/>
                    <rect x="192" y="77" width="16" height="4" rx="1" fill="var(--border-strong)"/>

                    <rect x="232" y="36" width="40" height="54" rx="3" fill="var(--bg-active)"/>
                    <rect x="232" y="68" width="40" height="22" rx="0" fill="var(--bg-hover)"/>
                    <rect x="236" y="70" width="24" height="4" rx="1" fill="var(--border)"/>
                    <rect x="236" y="77" width="16" height="4" rx="1" fill="var(--border-strong)"/>
                    <!-- Row of product cards -->
                    <rect x="12" y="98" width="60" height="50" rx="3" fill="var(--bg-active)"/>
                    <rect x="12" y="128" width="60" height="20" rx="0" fill="var(--bg-hover)"/>
                    <rect x="16" y="130" width="36" height="4" rx="1" fill="var(--border)"/>
                    <rect x="16" y="137" width="24" height="4" rx="1" fill="var(--border-strong)"/>

                    <rect x="80" y="98" width="60" height="50" rx="3" fill="var(--bg-active)"/>
                    <rect x="80" y="128" width="60" height="20" rx="0" fill="var(--bg-hover)"/>
                    <rect x="84" y="130" width="36" height="4" rx="1" fill="var(--border)"/>
                    <rect x="84" y="137" width="24" height="4" rx="1" fill="var(--border-strong)"/>

                    <rect x="148" y="98" width="60" height="50" rx="3" fill="var(--bg-active)"/>
                    <rect x="148" y="128" width="60" height="20" rx="0" fill="var(--bg-hover)"/>
                    <rect x="152" y="130" width="36" height="4" rx="1" fill="var(--border)"/>
                    <rect x="152" y="137" width="24" height="4" rx="1" fill="var(--border-strong)"/>

                    <rect x="216" y="98" width="60" height="50" rx="3" fill="var(--bg-active)"/>
                    <rect x="216" y="128" width="60" height="20" rx="0" fill="var(--bg-hover)"/>
                    <rect x="220" y="130" width="36" height="4" rx="1" fill="var(--border)"/>
                    <rect x="220" y="137" width="24" height="4" rx="1" fill="var(--border-strong)"/>
                </svg>
            <?php endif ?>

            <!-- Active badge overlay -->
            <?php if ($isActive): ?>
            <div class="sc-theme-card__active-badge">
                <svg width="11" height="11" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M2 6l3 3 5-5"/>
                </svg>
                Active
            </div>
            <?php endif ?>
        </div>

        <!-- Info -->
        <div class="sc-theme-card__body">
            <div class="sc-theme-card__header">
                <div>
                    <div class="sc-theme-card__name"><?= e($theme['name']) ?></div>
                    <div class="sc-theme-card__meta">v<?= e($theme['version']) ?> &middot; by <?= e($theme['author']) ?></div>
                </div>
                <?php if ($isActive): ?>
                    <span class="sc-badge sc-badge--green">Active</span>
                <?php endif ?>
            </div>

            <p class="sc-theme-card__desc"><?= e($theme['description']) ?></p>

            <?php if (!empty($theme['tags'])): ?>
            <div class="sc-theme-card__tags">
                <?php foreach ($theme['tags'] as $tag): ?>
                <span class="sc-theme-card__tag"><?= e($tag) ?></span>
                <?php endforeach ?>
            </div>
            <?php endif ?>
        </div>

        <!-- Actions -->
        <div class="sc-theme-card__footer">
            <?php if ($isActive): ?>
                <span class="sc-btn sc-btn--ghost sc-btn--sm" style="cursor:default; opacity:0.5;">Currently Active</span>
                <a href="/" target="_blank" class="sc-btn sc-btn--secondary sc-btn--sm">
                    <svg width="12" height="12" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M3 7.5h9M9 4l3 3.5L9 11"/>
                    </svg>
                    Preview store
                </a>
            <?php else: ?>
                <form method="POST" action="/admin?page=settings&view=themes" style="display:contents;">
                    <input type="hidden" name="activate_theme" value="<?= e($theme['slug']) ?>">
                    <button type="submit" class="sc-btn sc-btn--primary sc-btn--sm">Activate</button>
                </form>
                <a href="/" target="_blank" class="sc-btn sc-btn--ghost sc-btn--sm">Preview</a>
            <?php endif ?>
        </div>

    </div>
    <?php endforeach ?>

</div>
