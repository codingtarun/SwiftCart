<?php
$addresses = [
    ['id'=>1, 'label'=>'Home', 'name'=>'Tarun Chauhan', 'line1'=>'42, MG Road', 'line2'=>'Indiranagar', 'city'=>'Bengaluru', 'state'=>'Karnataka', 'pincode'=>'560038', 'phone'=>'+91 98765 43210', 'default'=>true],
    ['id'=>2, 'label'=>'Office', 'name'=>'Tarun Chauhan', 'line1'=>'WeWork, 4th Floor, Prestige Central', 'line2'=>'Brigade Road', 'city'=>'Bengaluru', 'state'=>'Karnataka', 'pincode'=>'560001', 'phone'=>'+91 98765 43210', 'default'=>false],
];

ob_start();
?>
<div class="account-content">
    <div class="account-content__header">
        <h1 class="account-content__title">Saved Addresses</h1>
        <button class="btn btn--primary btn--sm">+ Add Address</button>
    </div>

    <div class="address-grid">
        <?php foreach ($addresses as $addr): ?>
        <div class="address-card <?= $addr['default'] ? 'address-card--default' : '' ?>">
            <?php if ($addr['default']): ?>
            <span class="address-card__badge">Default</span>
            <?php endif ?>
            <div class="address-card__label"><?= e($addr['label']) ?></div>
            <div class="address-card__name"><?= e($addr['name']) ?></div>
            <div class="address-card__text">
                <?= e($addr['line1']) ?><br>
                <?php if ($addr['line2']): ?><?= e($addr['line2']) ?><br><?php endif ?>
                <?= e($addr['city']) ?>, <?= e($addr['state']) ?> – <?= e($addr['pincode']) ?><br>
                <?= e($addr['phone']) ?>
            </div>
            <div class="address-card__actions">
                <a href="#" class="address-card__action">Edit</a>
                <?php if (!$addr['default']): ?>
                <a href="#" class="address-card__action">Set as default</a>
                <a href="#" class="address-card__action address-card__action--danger">Delete</a>
                <?php endif ?>
            </div>
        </div>
        <?php endforeach ?>

        <!-- Add new card -->
        <button class="address-card address-card--add">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            <span>Add New Address</span>
        </button>
    </div>
</div>
<?php
$accountContent = ob_get_clean();
$accountPage = 'addresses';
require __DIR__ . '/../../partials/account-layout.php';
