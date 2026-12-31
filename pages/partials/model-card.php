<?php
/**
 * Kartu katalog model. Dipakai di beranda & halaman /model.
 * @var array $m  data model
 * @var bool  $compare  tampilkan checkbox bandingkan (opsional)
 */
$link = url('model/' . $m['slug']);
?>
<article class="model-card" data-cat="<?= e($m['category']) ?>" data-price="<?= (int) $m['price'] ?>" data-order="<?= (int) ($m['order'] ?? 99) ?>">
    <?php if ($m['badge']): ?><span class="badge"><?= e($m['badge']) ?></span><?php endif; ?>
    <?php if (!empty($compare)): ?>
        <label class="compare-check" title="Bandingkan">
            <input type="checkbox" value="<?= e($m['slug']) ?>" data-compare="<?= e($m['name']) ?>"> Bandingkan
        </label>
    <?php endif; ?>

    <a href="<?= $link ?>" class="model-card-img"><?= img('models/' . $m['slug'] . '/thumb.webp', $m['name'], 'ratio-wide') ?></a>

    <div class="model-card-body">
        <p class="model-brand">Mitsubishi</p>
        <h3><a href="<?= $link ?>"><?= e($m['name']) ?></a></h3>
        <p class="model-from">Mulai dari</p>
        <p class="price"><?= rupiah($m['price']) ?></p>

        <dl class="model-terms">
            <div><dt>DP mulai</dt><dd><?= $m['dp'] ? e($m['dp']) : 'Hubungi kami' ?></dd></div>
            <div><dt>Cicilan</dt><dd><?= $m['installment'] ? e($m['installment']) . '/bln' : 'Tanya sales' ?></dd></div>
        </dl>

        <?php if ($m['promo']): ?><p class="promo-tag"><?= e($m['promo']) ?></p><?php endif; ?>

        <div class="model-card-actions">
            <a href="<?= url('simulasi-kredit?model=' . $m['slug']) ?>" class="btn btn-primary btn-sm">Simulasi Kredit</a>
            <a href="<?= $link ?>" class="btn btn-outline btn-sm">Lihat Detail</a>
        </div>
    </div>
</article>
