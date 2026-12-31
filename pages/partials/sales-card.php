<?php
/** Profil sales. Data di config/config.php → $SITE['sales'] */
$s = $SITE['sales'];
$salesWa = 'https://wa.me/' . $SITE['whatsapp'] . '?text=' . rawurlencode('Halo Mas ' . $s['name'] . ', saya ingin konsultasi pembelian mobil Mitsubishi.');
?>
<section class="section sales-profile" data-reveal>
    <div class="container sales-grid">
        <div class="sales-portrait" data-tilt>
            <span class="sales-dots" aria-hidden="true"></span>
            <span class="sales-outline" aria-hidden="true"></span>
            <div class="sales-frame">
                <?= img($s['photo'], $s['name'] . ' – ' . $s['role'], 'sales-photo') ?>
                <span class="sales-shine" aria-hidden="true"></span>
                <span class="sales-curtain" aria-hidden="true"></span>
            </div>
        </div>
        <div class="sales-info">
            <span class="eyebrow rv">Sales Consultant Anda</span>
            <h2 class="rv"><?= e($s['name']) ?> <span class="sales-badge" title="Terverifikasi"><svg viewBox="0 0 24 24" width="26" height="26" role="img" aria-label="Terverifikasi"><path fill="#0095f6" d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m8.6 12.2 2.3 2.3 4.6-4.8" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></h2>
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
