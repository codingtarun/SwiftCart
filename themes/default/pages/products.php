<?php
/**
 * Products listing — Maison Eden
 * Placeholder data; replace with DB queries once models are wired.
 */

$pageTitle = 'The catalogue.';

$categories = [
    ['key'=>'all',              'label'=>'The Index',   'count'=>8],
    ['key'=>'Throws & Textiles','label'=>'Textiles',    'count'=>2],
    ['key'=>'Ceramics',         'label'=>'Ceramics',    'count'=>1],
    ['key'=>'Furniture',        'label'=>'Furniture',   'count'=>1],
    ['key'=>'Apothecary',       'label'=>'Apothecary',  'count'=>1],
    ['key'=>'Tableware',        'label'=>'Tableware',   'count'=>1],
    ['key'=>'Workwear',         'label'=>'Workwear',    'count'=>1],
];

$activeFilter = $_GET['cat'] ?? 'all';
$activeSort   = $_GET['sort'] ?? 'curator';

$products = [
    ['id'=>1,'name'=>'Linen Sorrento',      'italic'=>'Sorrento',      'slug'=>'linen-sorrento',    'price'=>184,'currency'=>'USD','tag'=>'New',        'category'=>'Throws & Textiles','origin'=>'Puglia, IT',     'image'=>null,'image_hover'=>null],
    ['id'=>2,'name'=>'Terra Vessel №04',    'italic'=>'Vessel №04',    'slug'=>'terra-vessel-04',   'price'=>96, 'currency'=>'USD','tag'=>'Edition of 40','category'=>'Ceramics',        'origin'=>'Oaxaca, MX',    'image'=>null,'image_hover'=>null],
    ['id'=>3,'name'=>'Oak Reading Stool',   'italic'=>'Reading Stool', 'slug'=>'oak-reading-stool', 'price'=>420,'currency'=>'USD','tag'=>null,          'category'=>'Furniture',        'origin'=>'Suffolk, UK',   'image'=>null,'image_hover'=>null],
    ['id'=>4,'name'=>'Bergamot & Fig',      'italic'=>'Bergamot & Fig','slug'=>'bergamot-fig',      'price'=>48, 'currency'=>'USD','tag'=>'Bestseller',  'category'=>'Apothecary',       'origin'=>'Cornwall, UK',  'image'=>null,'image_hover'=>null],
    ['id'=>5,'name'=>'Etna Glass Carafe',   'italic'=>'Etna Carafe',   'slug'=>'etna-carafe',       'price'=>128,'currency'=>'USD','tag'=>null,          'category'=>'Tableware',        'origin'=>'Murano, IT',    'image'=>null,'image_hover'=>null],
    ['id'=>6,'name'=>'Atelier Apron',       'italic'=>'Atelier',       'slug'=>'atelier-apron',     'price'=>78, 'currency'=>'USD','tag'=>null,          'category'=>'Workwear',         'origin'=>'Okayama, JP',   'image'=>null,'image_hover'=>null],
    ['id'=>7,'name'=>'Bronze Letter Opener','italic'=>'Letter Opener', 'slug'=>'bronze-letter-opener','price'=>64,'currency'=>'USD','tag'=>null,         'category'=>'Desk',             'origin'=>'Kyoto, JP',     'image'=>null,'image_hover'=>null],
    ['id'=>8,'name'=>'Rye Wool Blanket',    'italic'=>'Rye',           'slug'=>'rye-wool-blanket',  'price'=>245,'currency'=>'USD','tag'=>'Limited',     'category'=>'Throws & Textiles','origin'=>'W. Yorkshire, UK','image'=>null,'image_hover'=>null],
];

// Apply category filter
$list = $activeFilter === 'all'
    ? $products
    : array_values(array_filter($products, fn($p) => $p['category'] === $activeFilter));

// Apply sort
if ($activeSort === 'low')  usort($list, fn($a,$b) => $a['price'] - $b['price']);
if ($activeSort === 'high') usort($list, fn($a,$b) => $b['price'] - $a['price']);

$total = count($list);
?>

<!-- ── LISTING HEAD ──────────────────────────────────────────── -->
<div class="listing-head">
    <div class="lh-left">
        <div class="crumbs">Index / <span style="color:var(--ink)">Objects</span></div>
        <h1>The <span class="it">catalogue.</span></h1>
    </div>
    <div class="lh-right">
        Every piece currently in the index — filtered by room or sorted by price.
        Editions are marked. Stock is singular; when a piece is gone, it is gone.
    </div>
</div>

<!-- ── TOOLBAR ───────────────────────────────────────────────── -->
<div class="toolbar" data-toolbar>
    <div class="filters">
        <?php foreach ($categories as $cat): ?>
        <button class="<?= $activeFilter === $cat['key'] ? 'active' : '' ?>"
                data-filter-cat="<?= e($cat['key']) ?>">
            <?= e($cat['label']) ?>
            <span style="opacity:.5;margin-left:4px"><?= str_pad((string)$cat['count'], 2, '0', STR_PAD_LEFT) ?></span>
        </button>
        <?php endforeach ?>
    </div>
    <div class="right">
        <span><?= str_pad((string)$total, 2, '0', STR_PAD_LEFT) ?> objects</span>
        <span style="opacity:.4">·</span>
        <label for="sc-sort">Sort</label>
        <select id="sc-sort" data-sort-select>
            <option value="curator" <?= $activeSort === 'curator' ? 'selected' : '' ?>>Curator's</option>
            <option value="low"     <?= $activeSort === 'low'     ? 'selected' : '' ?>>Price · low</option>
            <option value="high"    <?= $activeSort === 'high'    ? 'selected' : '' ?>>Price · high</option>
        </select>
    </div>
</div>

<!-- ── GRID ──────────────────────────────────────────────────── -->
<div class="grid-4" id="sc-product-grid" data-product-grid>
    <?php foreach ($list as $p): ?>
    <?php require __DIR__ . '/../components/product-card.php'; ?>
    <?php endforeach ?>
</div>

<nav class="pagination" aria-label="Pagination">
    Showing 1–<?= $total ?> of <?= $total ?> objects
</nav>
