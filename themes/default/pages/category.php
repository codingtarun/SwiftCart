<?php
// Dummy — replaced with real category lookup in Session 8
$category = [
    'name'  => ucwords(str_replace('-', ' ', $slug ?? 'electronics')),
    'slug'  => $slug ?? 'electronics',
    'desc'  => 'Explore our curated collection of products in this category.',
    'count' => 48,
];

$products = [
    ['id'=>1,  'name'=>'Wireless Noise-Cancelling Headphones', 'slug'=>'wireless-headphones', 'price'=>4999, 'original_price'=>6999, 'rating'=>4.5, 'reviews'=>128, 'badge'=>'Sale', 'image'=>null],
    ['id'=>6,  'name'=>'Smart LED Desk Lamp',                  'slug'=>'smart-desk-lamp',     'price'=>2499, 'original_price'=>null, 'rating'=>4.4, 'reviews'=>52,  'badge'=>'New',  'image'=>null],
    ['id'=>8,  'name'=>'Portable Bluetooth Speaker',           'slug'=>'bluetooth-speaker',   'price'=>1999, 'original_price'=>2799, 'rating'=>4.5, 'reviews'=>97,  'badge'=>'Sale', 'image'=>null],
    ['id'=>9,  'name'=>'Ceramic Coffee Mug Set of 4',          'slug'=>'ceramic-mug-set',     'price'=>799,  'original_price'=>null, 'rating'=>4.6, 'reviews'=>134, 'badge'=>null,   'image'=>null],
    ['id'=>10, 'name'=>'Running Shoes Ultra Light',            'slug'=>'running-shoes',       'price'=>3499, 'original_price'=>4200, 'rating'=>4.4, 'reviews'=>211, 'badge'=>'Sale', 'image'=>null],
    ['id'=>11, 'name'=>'Bamboo Cutting Board Large',           'slug'=>'bamboo-cutting-board','price'=>649,  'original_price'=>null, 'rating'=>4.7, 'reviews'=>88,  'badge'=>null,   'image'=>null],
];
?>

<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url() ?>">Home</a>
            <span>/</span>
            <a href="<?= url('categories') ?>">Categories</a>
            <span>/</span>
            <span><?= e($category['name']) ?></span>
        </nav>
    </div>
</div>

<!-- Category header -->
<div class="category-header">
    <div class="container">
        <h1 class="category-header__name"><?= e($category['name']) ?></h1>
        <p class="category-header__desc"><?= e($category['desc']) ?> · <strong><?= $category['count'] ?> products</strong></p>
    </div>
</div>

<div class="container shop-layout">

    <!-- Sidebar -->
    <aside class="shop-sidebar">
        <div class="filter-group">
            <div class="filter-group__title">Price Range</div>
            <label class="filter-check"><input type="radio" name="price" value="0-500"> <span>Under ₹500</span></label>
            <label class="filter-check"><input type="radio" name="price" value="500-1000"> <span>₹500 – ₹1,000</span></label>
            <label class="filter-check"><input type="radio" name="price" value="1000-3000"> <span>₹1,000 – ₹3,000</span></label>
            <label class="filter-check"><input type="radio" name="price" value="3000+"> <span>₹3,000+</span></label>
        </div>
        <div class="filter-group">
            <div class="filter-group__title">Rating</div>
            <label class="filter-check"><input type="radio" name="rating" value="4"> <span>4★ & above</span></label>
            <label class="filter-check"><input type="radio" name="rating" value="3"> <span>3★ & above</span></label>
        </div>
        <div class="filter-group">
            <div class="filter-group__title">Availability</div>
            <label class="filter-check"><input type="checkbox" name="avail" value="instock"> <span>In Stock</span></label>
            <label class="filter-check"><input type="checkbox" name="avail" value="sale"> <span>On Sale</span></label>
        </div>
        <button class="btn btn--secondary btn--full btn--sm" style="margin-top: 8px;">Reset Filters</button>
    </aside>

    <!-- Main -->
    <div class="shop-main">
        <div class="sort-bar">
            <span class="sort-bar__count">Showing <strong><?= count($products) ?></strong> of <?= $category['count'] ?> products</span>
            <div class="sort-bar__right">
                <label class="sort-bar__label" for="sort-select">Sort by</label>
                <select id="sort-select" class="sort-bar__select">
                    <option>Most Popular</option>
                    <option>Newest First</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Top Rated</option>
                </select>
            </div>
        </div>

        <div class="product-grid">
            <?php foreach ($products as $p): ?>
            <?php require __DIR__ . '/../components/product-card.php'; ?>
            <?php endforeach ?>
        </div>

        <div class="pagination">
            <a href="#" class="pagination__btn pagination__btn--disabled">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M10 3L5 8l5 5"/></svg>
            </a>
            <a href="#" class="pagination__num pagination__num--active">1</a>
            <a href="#" class="pagination__num">2</a>
            <a href="#" class="pagination__num">3</a>
            <a href="#" class="pagination__btn">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 3l5 5-5 5"/></svg>
            </a>
        </div>
    </div>
</div>
