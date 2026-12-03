<?php $promos = data('content')['promos']; ?>
<section class="page-head">
    <div class="container">
        <h1>Promo</h1>
        <p>Penawaran spesial untuk pembelian kendaraan, servis, dan aksesoris.</p>
    </div>
</section>
<section class="section pt-0">
    <div class="container grid-3">
        <?php foreach ($promos as $p): ?>
            <a href="<?= url('promo/' . $p['slug']) ?>" class="card">
                <?= img('promo/' . $p['slug'] . '.jpg', $p['title'], 'ratio-video') ?>
                <div class="card-body">
                    <small class="muted"><?= e($p['period']) ?></small>
                    <h3><?= e($p['title']) ?></h3>
                    <p><?= e($p['excerpt']) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
