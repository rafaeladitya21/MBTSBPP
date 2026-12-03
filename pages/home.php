<?php
$c = data('content');
$models = data('models');
$categories = array_values(array_unique(array_column($models, 'category')));
$products = array_slice(data('products'), 0, 4);
?>

<!-- 1. Hero slider -->
<section class="hero" data-slider>
    <?php foreach ($c['hero'] as $i => $h): ?>
        <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>">
            <?= img($h['image'], $h['title'], 'hero-img') ?>
            <div class="hero-overlay"></div>
            <div class="container hero-content">
                <span class="eyebrow"><?= e($h['eyebrow']) ?></span>
                <h1><?= e($h['title']) ?></h1>
                <p><?= e($h['text']) ?></p>
                <a href="<?= url($h['link']) ?>" class="btn btn-light"><?= e($h['cta']) ?></a>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="hero-dots">
        <?php foreach ($c['hero'] as $i => $h): ?>
            <button class="dot<?= $i === 0 ? ' is-active' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<!-- 2. Lineup model -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Temukan Kendaraan Anda</h2>
                <p>Pilih model yang sesuai dengan gaya dan kebutuhan Anda.</p>
            </div>
            <a href="<?= url('bandingkan') ?>" class="link-arrow">Bandingkan Kendaraan <?= icon('arrow', 16) ?></a>
        </div>
        <div class="tabs" data-tabs="lineup">
            <button class="tab is-active" data-filter="all">Semua</button>
            <?php foreach ($categories as $cat): ?>
                <button class="tab" data-filter="<?= e($cat) ?>"><?= e($cat) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="carousel" data-carousel>
            <button class="carousel-btn prev" aria-label="Sebelumnya"><?= icon('left') ?></button>
            <div class="carousel-track" data-tabs-target="lineup">
                <?php foreach ($models as $m) include ROOT . '/pages/partials/model-card.php'; ?>
            </div>
            <button class="carousel-btn next" aria-label="Berikutnya"><?= icon('right') ?></button>
        </div>
    </div>
</section>

<!-- 4. Promo -->
<section class="section bg-soft">
    <div class="container">
        <div class="section-head">
            <div><h2>Promo Spesial</h2><p>Penawaran terbaik bulan ini.</p></div>
            <a href="<?= url('promo') ?>" class="link-arrow">Semua promo <?= icon('arrow', 16) ?></a>
        </div>
        <div class="grid-3">
            <?php foreach ($c['promos'] as $p): ?>
                <a href="<?= url('promo/' . $p['slug']) ?>" class="card">
                    <?= img('promo/' . $p['slug'] . '.jpg', $p['title'], 'ratio-video') ?>
                    <div class="card-body">
                        <small class="muted"><?= e($p['period']) ?></small>
                        <h3><?= e($p['title']) ?></h3>
                        <p><?= e($p['excerpt']) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 5. Pilih kendaraan favorit -->
<section class="section">
    <div class="container picker" data-picker>
        <div class="picker-text">
            <span class="eyebrow">Ekspresikan Petualanganmu</span>
            <h2>Pilih Kendaraan Favoritmu</h2>
            <select class="input" data-picker-select>
                <?php foreach ($models as $m): ?>
                    <option value="<?= e($m['slug']) ?>"><?= e($m['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php foreach ($models as $i => $m): ?>
                <div class="picker-info" data-slug="<?= e($m['slug']) ?>"<?= $i ? ' hidden' : '' ?>>
                    <p><?= e($m['tagline']) ?></p>
                    <dl class="spec-mini">
                        <?php foreach ($m['specs'] as $k => $v): ?>
                            <div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div>
                        <?php endforeach; ?>
                    </dl>
                    <div class="btn-row">
                        <a href="<?= url('model/' . $m['slug']) ?>" class="btn btn-primary">Selengkapnya</a>
                        <a href="<?= url('bandingkan?a=' . $m['slug']) ?>" class="btn btn-outline">Bandingkan</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="picker-image">
            <?php foreach ($models as $i => $m): ?>
                <div data-slug="<?= e($m['slug']) ?>"<?= $i ? ' hidden' : '' ?>><?= img('models/' . $m['slug'] . '/thumb.webp', $m['name'], 'ratio-wide') ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. Shop -->
<section class="section bg-soft">
    <div class="container">
        <div class="section-head">
            <div><h2>Shop Aksesoris & Suku Cadang</h2><p>Produk asli, belanja online, dikirim ke rumah.</p></div>
            <a href="<?= url('shop') ?>" class="link-arrow">Lihat semua produk <?= icon('arrow', 16) ?></a>
        </div>
        <div class="grid-4">
            <?php foreach ($products as $p) include ROOT . '/pages/partials/product-card.php'; ?>
        </div>
    </div>
</section>

