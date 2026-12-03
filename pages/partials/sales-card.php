<?php
/** Profil sales. Data di config/config.php → $SITE['sales'] */
$s = $SITE['sales'];
$salesWa = 'https://wa.me/' . $SITE['whatsapp'] . '?text=' . rawurlencode('Halo Mas ' . $s['name'] . ', saya ingin konsultasi pembelian mobil Mitsubishi.');
?>
<section class="section sales-profile" data-reveal>
    <div class="container sales-grid">
        <div class="sales-portrait rv rv-left" data-tilt>
            <div class="sales-frame">
                <?= img($s['photo'], $s['name'] . ' – ' . $s['role'], 'sales-photo') ?>
                <span class="sales-shine" aria-hidden="true"></span>
            </div>        </div>
        <div class="sales-info">
            <span class="eyebrow rv">Sales Consultant Anda</span>
            <h2 class="rv"><?= e($s['name']) ?> <span class="sales-badge"><?= icon('badge-check', 22) ?></span></h2>
            <p class="sales-role rv"><?= e($s['role']) ?></p>
            <p class="muted rv"><?= e($s['bio']) ?></p>
            <ul class="sales-contact rv">
                <li><?= icon('phone', 18) ?><a href="tel:<?= e(preg_replace('/\D/', '', $SITE['phone'])) ?>"><?= e($SITE['phone']) ?></a></li>
                <li><?= icon('mail', 18) ?><a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></li>
            </ul>
            <div class="btn-row rv">
                <a href="<?= e($salesWa) ?>" class="btn btn-primary" target="_blank" rel="noopener"><?= icon('chat', 18) ?> Chat WhatsApp</a>
                <a href="<?= url('test-drive') ?>" class="btn btn-outline">Jadwalkan Test Drive</a>
            </div>
            <div class="sales-social rv">
                <?php foreach ($SITE['social'] as $name => $link): if ($link === '#' || $link === '') continue; ?>
                    <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e($name) ?>"><?= icon(strtolower($name), 20) ?><span><?= e($name) ?></span></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
