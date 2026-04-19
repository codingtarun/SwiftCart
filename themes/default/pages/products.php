<?php
/**
 * Products listing — Maison Eden layout
 * Placeholder data; replace with DB queries once models are wired.
 */

$pageTitle = 'All Objects';

$tags = ['All', 'New', 'Edition', 'Living', 'Table', 'Shelf'];
$activeTag = e($_GET['tag'] ?? 'All');

$sortOptions = [
    'featured'  => 'Featured',
    'new'       => 'Newest',
    'price-asc' => 'Price: low–high',
    'price-desc'=> 'Price: high–low',
];
$activeSort = e($_GET['sort'] ?? 'featured');

$products = [
    ['id'=>1, 'name'=>'Linen Throw No. 04',       'slug'=>'linen-throw-04',      'price'=>12900,'original_price'=>null, 'badge'=>'New',     'image'=>null,'image_hover'=>null],
    ['id'=>2, 'name'=>'Brass Candlestick Pair',    'slug'=>'brass-candlestick',   'price'=>8400, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
    ['id'=>3, 'name'=>'Handthrown Bowl, Smoke',    'slug'=>'bowl-smoke',          'price'=>6200, 'original_price'=>7800, 'badge'=>'Edition', 'image'=>null,'image_hover'=>null],
    ['id'=>4, 'name'=>'Oak Tray, Large',            'slug'=>'oak-tray-large',      'price'=>9500, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
    ['id'=>5, 'name'=>'Linen Cushion, Bone',       'slug'=>'cushion-bone',        'price'=>5400, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
    ['id'=>6, 'name'=>'Marble Coaster Set',         'slug'=>'marble-coasters',     'price'=>4800, 'original_price'=>6000, 'badge'=>'Sale',    'image'=>null,'image_hover'=>null],
    ['id'=>7, 'name'=>'Wax Taper Bundle',           'slug'=>'wax-tapers',          'price'=>2200, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
    ['id'=>8, 'name'=>'Glass Bud Vase',             'slug'=>'glass-bud-vase',      'price'=>3600, 'original_price'=>null, 'badge'=>'New',     'image'=>null,'image_hover'=>null],
    ['id'=>9, 'name'=>'Ceramic Pour-Over',          'slug'=>'ceramic-pour-over',   'price'=>7200, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
    ['id'=>10,'name'=>'Wool Blanket, Graphite',     'slug'=>'wool-blanket-graphite','price'=>18500,'original_price'=>22000,'badge'=>'Sale',   'image'=>null,'image_hover'=>null],
    ['id'=>11,'name'=>'Rattan Bread Basket',        'slug'=>'rattan-bread-basket', 'price'=>3100, 'original_price'=>null, 'badge'=>null,      'image'=>null,'image_hover'=>null],
    ['id'=>12,'name'=>'Beeswax Pillar Candle',      'slug'=>'beeswax-pillar',      'price'=>1800, 'original_price'=>null, 'badge'=>'New',     'image'=>null,'image_hover'=>null],
];

$total = count($products);
?>

<!-- ── LISTING HEAD ──────────────────────────────────────────────── -->
<div class="listing-head">
    <h1>Objects</h1>
    <p><?= $total ?> items</p>
</div>

<!-- ── TOOLBAR ──────────────────────────────────────────────────── -->
<div class="toolbar" data-toolbar>

    <div class="toolbar-tags" role="list" aria-label="Filter by tag">
        <?php foreach ($tags as $tag): ?>
        <a href="<?= url('products' . ($tag !== 'All' ? '?tag=' . urlencode(strtolower($tag)) : '')) ?>"
           class="tag-pill<?= (strtolower($activeTag) === strtolower($tag) || ($tag === 'All' && $activeTag === 'All')) ? ' is-active' : '' ?>"
           data-filter-tag="<?= e(strtolower($tag)) ?>"
           role="listitem"><?= e($tag) ?></a>
        <?php endforeach ?>
    </div>

    <div class="toolbar-sort">
        <label for="sc-sort" class="sr-only">Sort by</label>
        <select id="sc-sort" data-sort-select>
            <?php foreach ($sortOptions as $val => $label): ?>
            <option value="<?= e($val) ?>"<?= $activeSort === $val ? ' selected' : '' ?>>
                <?= e($label) ?>
            </option>
            <?php endforeach ?>
        </select>
    </div>

</div>

<!-- ── PRODUCT GRID ──────────────────────────────────────────────── -->
<div class="grid-4" id="sc-product-grid" data-product-grid>
    <?php foreach ($products as $p): ?>
    <?php require __DIR__ . '/../components/product-card.php'; ?>
    <?php endforeach ?>
</div>

<!-- ── PAGINATION (static placeholder) ─────────────────────────── -->
<nav class="pagination" aria-label="Pagination">
    <span class="page-info">Showing 1–<?= $total ?> of <?= $total ?> objects</span>
</nav>
