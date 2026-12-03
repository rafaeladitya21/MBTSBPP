<?php $models = data('models'); ?>
<section class="page-head">
    <div class="container">
        <h1>Unduh Brosur</h1>
        <p>Brosur lengkap berisi fitur, spesifikasi, dan pilihan warna.</p>
    </div>
</section>
<section class="section pt-0">
    <div class="container grid-3">
        <?php foreach ($models as $m):
            $pdf = 'assets/docs/brosur-' . $m['slug'] . '.pdf';
            $has = is_file(ROOT . '/' . $pdf); ?>
            <div class="model-card">
                <?= img('models/' . $m['slug'] . '/thumb.webp', $m['name'], 'ratio-wide') ?>
                <h3><?= e($m['name']) ?></h3>
                <?php if ($has): ?>
                    <a href="<?= url($pdf) ?>" class="btn btn-outline btn-sm" download><?= icon('file', 16) ?> Unduh PDF</a>
                <?php else: ?>
                    <span class="muted small">Belum tersedia — taruh file di <code><?= e($pdf) ?></code></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
