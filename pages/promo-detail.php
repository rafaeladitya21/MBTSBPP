<?php
$p = find_by_slug(data('content')['promos'], $slug) ?? not_found();
$title = $p['title'];
?>
<article class="section">
    <div class="container narrow">
        <a href="<?= url('promo') ?>" class="back-link"><?= icon('left', 16) ?> Semua promo</a>
        <small class="muted"><?= e($p['period']) ?></small>
        <h1><?= e($p['title']) ?></h1>
        <?= img('promo/' . $p['slug'] . '.jpg', $p['title'], 'ratio-video rounded') ?>
        <div class="prose">
            <p><?= e($p['excerpt']) ?></p>
            <h3>Syarat & Ketentuan</h3>
            <ul>
                <li>Berlaku selama periode promo di dealer resmi yang berpartisipasi.</li>
                <li>Tidak dapat digabung dengan promo lain.</li>
                <li>Hubungi dealer terdekat untuk informasi lebih lanjut.</li>
            </ul>
        </div>
        <div class="btn-row mt">
            <a href="<?= url('hubungi-kami?topik=' . urlencode($p['title'])) ?>" class="btn btn-primary">Tanya Promo Ini</a>
            <a href="<?= url('cari-dealer') ?>" class="btn btn-outline">Cari Dealer</a>
        </div>
    </div>
</article>
