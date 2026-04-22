<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="<?= e($_SESSION['csrf_token'] ?? '') ?>">
    <title><?= e($pageTitle ?? $title ?? \Core\Config::get('store.name', 'Maison Èden · SwiftCart')) ?></title>
    <meta name="description" content="<?= e($metaDesc ?? 'A small, slow catalogue of objects for considered rooms.') ?>">
    <link rel="stylesheet" href="<?= theme_asset('css/theme.css') ?>">
</head>
<body>

<?php require __DIR__ . '/../partials/header.php'; ?>

<main id="main-content">
    <?= $content ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>

<script src="<?= theme_asset('js/theme.js') ?>" defer></script>
</body>
</html>
