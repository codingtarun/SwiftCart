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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;1,9..144,300;1,9..144,400&family=Inter:wght@400;500&family=JetBrains+Mono:wght@400&display=swap">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<a href="#main-content" class="skip-link">Skip to main content</a>

<?php require __DIR__ . '/../partials/header.php'; ?>

<main id="main-content">
    <?= $content ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>

<script src="/assets/js/theme.js" type="module"></script>
</body>
</html>
