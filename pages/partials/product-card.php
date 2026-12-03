<?php /** @var array $p */ ?>
<div class="product-card" data-cat="<?= e($p['category']) ?>">
    <a href="<?= url('shop/' . $p['slug']) ?>">
        <?= img('products/' . $p['slug'] . '.jpg', $p['name'], 'ratio-square') ?>
    </a>
    <div class="card-body">
        <small class="muted"><?= e($p['category']) ?></small>
        <a href="<?= url('shop/' . $p['slug']) ?>"><h3><?= e($p['name']) ?></h3></a>
        <p class="price"><?= rupiah($p['price']) ?></p>
        <a class="btn btn-outline btn-sm btn-block" href="<?= e(wa_order_link($p['name'])) ?>" target="_blank" rel="noopener">
            <?= icon('chat', 16) ?> Pesan via WhatsApp
        </a>
    </div>
</div>
