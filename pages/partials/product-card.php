<?php /** @var array $p */ ?>
<div class="product-card" data-cat="<?= e($p['category']) ?>">
    <a href="<?= url('shop/' . $p['slug']) ?>">
        <?= img('products/' . $p['slug'] . '.jpg', $p['name'], 'ratio-square') ?>
    </a>
    <div class="card-body">
        <small class="muted"><?= e($p['category']) ?></small>
        <a href="<?= url('shop/' . $p['slug']) ?>"><h3><?= e($p['name']) ?></h3></a>
        <p class="price"><?= rupiah($p['price']) ?></p>
        <button class="btn btn-outline btn-sm btn-block" data-add-cart='<?= e(json_encode(['slug' => $p['slug'], 'name' => $p['name'], 'price' => $p['price']])) ?>'>
            <?= icon('cart', 16) ?> Tambah ke Keranjang
        </button>
    </div>
</div>
