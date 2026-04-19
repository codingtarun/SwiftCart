<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="">
    <title><?= e($pageTitle ?? $title ?? \Core\Config::get('store.name', 'SwiftCart')) ?></title>
    <meta name="description" content="<?= e($metaDesc ?? 'Fast stores for small business.') ?>">
    <link rel="icon" type="image/png" href="/assets/images/brand/swiftcart-icon-32.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="<?= theme_asset('css/theme.css') ?>">
</head>
<body>

<a href="#main-content" class="skip-link">Skip to main content</a>

<?php require THEMES . '/default/partials/header.php'; ?>

<main id="main-content">
    <?= $content ?>
</main>

<?php require THEMES . '/default/partials/footer.php'; ?>

<script src="/assets/js/theme.js" type="module"></script>
</body>
</html>
