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
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<header class="site-header">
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
                            <?php foreach ($models as $m): ?>
                                <a href="<?= url('model/' . $m['slug']) ?>" class="mega-card" data-cat="<?= e($m['category']) ?>">
                                    <?= img('models/' . $m['slug'] . '/thumb.webp', $m['name'], 'ratio-wide') ?>
                                    <span class="badge"><?= e($m['badge']) ?></span>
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
            <a href="<?= url('shop') ?>" class="nav-link<?= active('shop', $route) ?>">Shop</a>
            <a href="<?= url('promo') ?>" class="nav-link<?= active('promo', $route) ?>">Promo</a>
            <div class="nav-item has-drop">
                <button class="nav-link">Shopping Tools <?= icon('chevron', 16) ?></button>
                <div class="drop">
                    <a href="<?= url('test-drive') ?>">Test Drive</a>
                    <a href="<?= url('simulasi-kredit') ?>">Simulasi Kredit</a>
                    <a href="<?= url('brosur') ?>">Unduh Brosur</a>
                    <a href="<?= url('cari-dealer') ?>">Cari Dealer</a>
                    <a href="<?= url('hubungi-kami') ?>">Konsultasi Pembelian</a>
                </div>
            </div>
        </nav>

        <div class="header-actions">
            <a href="<?= url('keranjang') ?>" class="icon-btn cart-btn" aria-label="Keranjang">
                <?= icon('cart') ?><span class="cart-count" data-cart-count hidden>0</span>
            </a>
            <a href="<?= url('test-drive') ?>" class="btn btn-primary btn-sm hide-mobile">Test Drive</a>
            <button class="icon-btn nav-toggle" id="navToggle" aria-label="Menu"><?= icon('menu') ?></button>
        </div>
    </div>
</header>

<main>
