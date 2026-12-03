<?php
$models = data('models');
$categories = array_values(array_unique(array_column($models, 'category')));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title ?? '') !== 'Beranda' ? ($title . ' | ' . $SITE['name']) : $SITE['name'] . ' | ' . $SITE['tagline']) ?></title>
    <?php if ($fav = brand_file('favicon', ['svg', 'png', 'ico'])): ?>
        <link rel="icon" href="<?= asset($fav) ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=<?= filemtime(ROOT . '/assets/css/style.css') ?>">
</head>
<body>

<header class="site-header" data-header>
    <div class="container header-inner">
        <a href="<?= url() ?>" class="logo">
            <?= brand_logo() ?>
        </a>

        <nav class="main-nav" id="mainNav">
            <div class="nav-item has-mega">
                <button class="nav-link<?= active('model', $route) ?>">Model <?= icon('chevron', 16) ?></button>
                <div class="mega">
                    <div class="container">
                        <div class="tabs" data-tabs="mega">
                            <button class="tab is-active" data-filter="all">Semua</button>
                            <?php foreach ($categories as $c): ?>
                                <button class="tab" data-filter="<?= e($c) ?>"><?= e($c) ?></button>
                            <?php endforeach; ?>
                        </div>
                        <div class="mega-grid" data-tabs-target="mega">
                            <?php foreach (array_values($models) as $mi => $m): ?>
                                <a href="<?= url('model/' . $m['slug']) ?>" class="mega-card" data-cat="<?= e($m['category']) ?>" style="--i:<?= $mi ?>">
                                    <?= img('models/' . $m['slug'] . '/thumb.webp', $m['name'], 'ratio-wide') ?>
                                    <?php if ($m['badge']): ?><span class="badge"><?= e($m['badge']) ?></span><?php endif; ?>
                                    <strong><?= e($m['name']) ?></strong>
                                    <small>Mulai dari <?= rupiah($m['price']) ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="mega-foot">
                            <a href="<?= url('model') ?>" class="link-arrow">Lihat semua model <?= icon('arrow', 16) ?></a>
                            <a href="<?= url('bandingkan') ?>" class="link-arrow">Bandingkan Kendaraan <?= icon('arrow', 16) ?></a>
                        </div>
                    </div>
                </div>
            </div>
            <a href="<?= url('promo') ?>" class="nav-link<?= active('promo', $route) ?>">Promo</a>
            <a href="<?= url('galeri-customer') ?>" class="nav-link<?= active('galeri-customer', $route) ?>">Galeri Customer</a>
            <div class="nav-item has-drop">
                <button class="nav-link">Layanan <?= icon('chevron', 14) ?></button>
                <div class="drop">
                    <?php foreach ([
                        ['test-drive', 'steering-wheel', 'Test Drive', 'Coba langsung sebelum membeli'],
                        ['simulasi-kredit', 'calc', 'Simulasi Kredit', 'Hitung DP & cicilan per bulan'],
                        ['brosur', 'file', 'Unduh Brosur', 'Spesifikasi lengkap tiap model'],
                        ['cari-dealer', 'pin', 'Cari Dealer', 'Lokasi dealer di Balikpapan'],
                        ['hubungi-kami', 'chat', 'Konsultasi Pembelian', 'Tanya harga & promo terbaru'],
                    ] as [$href, $ic, $label, $desc]): ?>
                        <a href="<?= url($href) ?>" class="drop-item">
                            <span class="drop-ico"><?= icon($ic, 18) ?></span>
                            <span><b><?= e($label) ?></b><small><?= e($desc) ?></small></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="nav-cta">
                <p>Konsultasi gratis dengan Mas <?= e($SITE['sales']['name']) ?></p>
                <a href="https://wa.me/<?= e($SITE['whatsapp']) ?>" class="btn btn-primary btn-block" target="_blank" rel="noopener"><?= icon('chat', 18) ?> Chat WhatsApp</a>
                <a href="<?= url('test-drive') ?>" class="btn btn-outline btn-block">Jadwalkan Test Drive</a>
            </div>
        </nav>

        <div class="header-actions">
            <a href="https://wa.me/<?= e($SITE['whatsapp']) ?>" class="hdr-wa hide-mobile" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
                <?= icon('phone', 16) ?><span><?= e($SITE['phone']) ?></span>
            </a>
            <a href="<?= url('test-drive') ?>" class="btn btn-primary btn-sm hide-mobile">Test Drive</a>
            <button class="nav-toggle" id="navToggle" aria-label="Menu"><span></span><span></span></button>
        </div>
    </div>
</header>

<main>
