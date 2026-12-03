<?php
/**
 * Satu promo: poster + angka penawaran ala lembar spesifikasi.
 * Butuh: $p (data promo), opsional $showTerms (bool).
 */
$waText = 'Halo Mas ' . $SITE['sales']['name'] . ', saya mau klaim promo ' . $p['title'] . '. Boleh info detailnya?';
$waHref = 'https://wa.me/' . $SITE['whatsapp'] . '?text=' . rawurlencode($waText);
?>
<div class="pf">
    <a href="<?= e(asset('img/promo/' . $p['slug'] . '.jpg')) ?>" class="pf-poster" target="_blank" rel="noopener" aria-label="Lihat poster promo ukuran penuh">
        <?= img('promo/' . $p['slug'] . '.jpg', $p['title']) ?>
    </a>

    <div class="pf-info">
        <p class="pf-meta"><span>Promo</span><i></i><span><?= e($p['period']) ?></span></p>
        <h2 class="pf-title"><?= e($p['title']) ?></h2>
        <?php if (!empty($p['tagline'])): ?><p class="pf-tagline"><?= e($p['tagline']) ?></p><?php endif; ?>

        <?php if (!empty($p['offers'])): ?>
            <dl class="pf-offers">
                <?php foreach ($p['offers'] as [$val, $lbl]): ?>
                    <div><dt><?= e($val) ?><sup>*</sup></dt><dd><?= e($lbl) ?></dd></div>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>

        <div class="pf-actions">
            <a href="<?= e($waHref) ?>" class="btn btn-primary" target="_blank" rel="noopener">Klaim Promo</a>
            <?php if (!empty($p['model'])): ?>
                <a href="<?= url('simulasi-kredit?model=' . $p['model']) ?>" class="pf-link">Hitung cicilan <?= icon('arrow', 16) ?></a>
            <?php endif; ?>
        </div>
        <p class="pf-note">*Syarat &amp; ketentuan berlaku.</p>

        <?php if (!empty($showTerms) && !empty($p['terms'])): ?>
            <div class="pf-terms">
                <h4>Syarat &amp; Ketentuan</h4>
                <ul><?php foreach ($p['terms'] as $t): ?><li><?= e(ltrim($t, '*')) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
    </div>
</div>
