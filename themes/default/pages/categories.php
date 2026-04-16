<?php
$categories = [
    ['name'=>'Electronics',   'slug'=>'electronics',   'count'=>48,  'color'=>'#EFF6FF', 'desc'=>'Phones, laptops, audio & more',
     'icon'=>'<path d="M4 3h8v10H4z"/><path d="M8 13v3M5 16h6"/><rect x="2" y="5" width="12" height="8" rx="1"/>'],
    ['name'=>'Fashion',       'slug'=>'fashion',       'count'=>92,  'color'=>'#FDF2F8', 'desc'=>'Clothing, footwear & accessories',
     'icon'=>'<path d="M6 2l2 4h4l2-4"/><path d="M4 6l-2 12h16L16 6"/><path d="M8 6v8M12 6v8"/>'],
    ['name'=>'Home & Living', 'slug'=>'home-living',   'count'=>35,  'color'=>'#F0FDF4', 'desc'=>'Furniture, decor & kitchenware',
     'icon'=>'<path d="M2 10L8 4l6 6"/><path d="M4 10v6h8v-6"/><path d="M7 16v-4h2v4"/>'],
    ['name'=>'Sports',        'slug'=>'sports',        'count'=>29,  'color'=>'#FFFBEB', 'desc'=>'Fitness, outdoor & sporting goods',
     'icon'=>'<circle cx="8" cy="8" r="6"/><path d="M8 2c2 3 2 8 0 12"/><path d="M2 8c3-2 8-2 12 0"/>'],
    ['name'=>'Books',         'slug'=>'books',         'count'=>114, 'color'=>'#FFF7ED', 'desc'=>'Fiction, non-fiction, textbooks',
     'icon'=>'<rect x="3" y="2" width="10" height="13" rx="1"/><path d="M3 6h10M3 10h7"/>'],
    ['name'=>'Beauty',        'slug'=>'beauty',        'count'=>57,  'color'=>'#FDF4FF', 'desc'=>'Skincare, makeup & fragrances',
     'icon'=>'<path d="M8 2v6l2 2"/><circle cx="8" cy="11" r="4"/>'],
    ['name'=>'Groceries',     'slug'=>'groceries',     'count'=>203, 'color'=>'#F0FDF4', 'desc'=>'Fresh produce, pantry & beverages',
     'icon'=>'<path d="M1 3h2l1.5 8h9L15 5H4M7 16a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/>'],
    ['name'=>'Toys & Games',  'slug'=>'toys-games',    'count'=>67,  'color'=>'#FFF7ED', 'desc'=>'Board games, puzzles & kids toys',
     'icon'=>'<rect x="2" y="6" width="12" height="9" rx="2"/><path d="M8 6V4M5 9h6M5 12h4"/>'],
    ['name'=>'Automotive',    'slug'=>'automotive',    'count'=>41,  'color'=>'#F8FAFC', 'desc'=>'Car accessories & maintenance',
     'icon'=>'<path d="M5 7l2-4h6l2 4"/><rect x="1" y="7" width="14" height="7" rx="2"/><circle cx="4" cy="14" r="1"/><circle cx="12" cy="14" r="1"/>'],
    ['name'=>'Stationery',    'slug'=>'stationery',    'count'=>38,  'color'=>'#EFF6FF', 'desc'=>'Office supplies & art materials',
     'icon'=>'<path d="M12 2l2 2-9 9-3 1 1-3z"/><path d="M14 4l-2 2"/>'],
    ['name'=>'Pet Supplies',  'slug'=>'pet-supplies',  'count'=>22,  'color'=>'#FDF2F8', 'desc'=>'Food, toys & accessories for pets',
     'icon'=>'<circle cx="6" cy="5" r="2"/><circle cx="10" cy="3" r="2"/><path d="M4 14s0-5 4-5 4 5 4 5H4z"/>'],
    ['name'=>'Health',        'slug'=>'health',        'count'=>89,  'color'=>'#F0FDF4', 'desc'=>'Vitamins, supplements & wellness',
     'icon'=>'<path d="M8 2v12M2 8h12"/><circle cx="8" cy="8" r="6"/>'],
];
?>

<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url() ?>">Home</a>
            <span>/</span>
            <span>All Categories</span>
        </nav>
    </div>
</div>

<div class="container" style="padding-top:40px; padding-bottom:64px;">
    <div class="section-header" style="margin-bottom:32px;">
        <div>
            <h1 class="section-title">Shop by Category</h1>
            <p class="section-sub"><?= count($categories) ?> categories · Thousands of products</p>
        </div>
    </div>

    <div class="category-grid category-grid--lg">
        <?php foreach ($categories as $cat): ?>
        <a href="<?= url('category/' . $cat['slug']) ?>" class="category-card category-card--lg"
           style="--cat-color: <?= e($cat['color']) ?>">
            <div class="category-card__icon">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <?= $cat['icon'] ?>
                </svg>
            </div>
            <div class="category-card__name"><?= e($cat['name']) ?></div>
            <div class="category-card__desc"><?= e($cat['desc']) ?></div>
            <div class="category-card__count"><?= $cat['count'] ?> products</div>
        </a>
        <?php endforeach ?>
    </div>
</div>
