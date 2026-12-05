<?php
$models = data('models');
$picked = [];
foreach (['a', 'b', 'c'] as $k) {
    $picked[$k] = find_by_slug($models, $_GET[$k] ?? null);
}
$specKeys = [];
foreach ($models as $m) $specKeys = array_unique(array_merge($specKeys, array_keys($m['specs'])));
?>
<section class="page-head">
    <div class="container">
        <h1>Bandingkan Kendaraan</h1>
        <p>Pilih hingga 3 model untuk dibandingkan.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <form method="get" class="compare-grid">
            <?php foreach ($picked as $k => $m): ?>
                <div class="compare-col">
                    <select name="<?= $k ?>" class="input" data-native="mobile" aria-label="Pilih model" onchange="this.form.submit()">
                        <option value="">Pilih model</option>
                        <?php foreach ($models as $opt): ?>
                            <option value="<?= e($opt['slug']) ?>"<?= $m && $m['slug'] === $opt['slug'] ? ' selected' : '' ?>><?= e($opt['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($m): ?>
                        <?= img('models/' . $m['slug'] . '/thumb.webp', $m['name'], 'ratio-wide') ?>
                        <h3><?= e($m['name']) ?></h3>
                        <p class="price"><?= rupiah($m['price']) ?></p>
                        <dl class="compare-specs">
                            <div><dt>Kategori</dt><dd><?= e($m['category']) ?></dd></div>
                            <?php foreach ($specKeys as $sk): ?>
                                <div><dt><?= e($sk) ?></dt><dd><?= e($m['specs'][$sk] ?? '–') ?></dd></div>
                            <?php endforeach; ?>
                            <div><dt>DP mulai</dt><dd><?= $m['dp'] ? e($m['dp']) : 'Hubungi kami' ?></dd></div>
                        </dl>
                        <a href="<?= url('model/' . $m['slug']) ?>" class="btn btn-outline btn-sm btn-block">Lihat Detail</a>
                    <?php else: ?>
                        <div class="compare-empty"><?= icon('car', 40) ?><span>Belum dipilih</span></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </form>
    </div>
</section>
