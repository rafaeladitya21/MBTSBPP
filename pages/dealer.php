<?php
$dealers = data('content')['dealers'];
$cities = array_values(array_unique(array_column($dealers, 'city')));
$city = $_GET['kota'] ?? '';
$list = $city ? array_filter($dealers, fn($d) => $d['city'] === $city) : $dealers;
?>
<section class="page-head">
    <div class="container">
        <h1>Cari Dealer</h1>
        <p>Temukan dealer resmi terdekat untuk penjualan, servis, dan suku cadang.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <form method="get" class="inline-form">
            <select class="input" name="kota" onchange="this.form.submit()">
                <option value="">Semua kota</option>
                <?php foreach ($cities as $c): ?><option<?= $c === $city ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
            </select>
        </form>
        <div class="dealer-layout">
            <div class="dealer-list">
                <?php foreach ($list as $d): ?>
                    <div class="dealer-card">
                        <h3><?= e($d['name']) ?></h3>
                        <p class="muted"><?= icon('pin', 16) ?> <?= e($d['address']) ?></p>
                        <p class="muted"><?= icon('phone', 16) ?> <?= e($d['phone']) ?></p>
                        <div class="chips"><?php foreach ($d['services'] as $s): ?><span class="chip"><?= e($s) ?></span><?php endforeach; ?></div>
                        <div class="btn-row">
                            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($d['address']) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Petunjuk Arah</a>
                            <a href="<?= url('test-drive') ?>" class="btn btn-primary btn-sm">Test Drive</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="map-box"><?= img('banners/map.jpg', 'Peta dealer', 'map-img') ?></div>
        </div>
    </div>
</section>
