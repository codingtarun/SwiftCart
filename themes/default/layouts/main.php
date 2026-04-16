<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="">
    <title><?= e($pageTitle ?? $title ?? \Core\Config::get('store.name', 'SwiftCart')) ?></title>
    <meta name="description" content="<?= e($metaDesc ?? 'Fast stores for small business.') ?>">
    <link rel="icon" type="image/png" href="/assets/images/brand/swiftcart-icon-32.png">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<?php require __DIR__ . '/../partials/header.php'; ?>

<main id="main-content">
    <?= $content ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>

<script src="/assets/js/theme.js" type="module"></script>
</body>
</html>
