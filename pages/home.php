<?php
$c = data('content');
$models = data('models');
$categories = array_values(array_unique(array_column($models, 'category')));
?>

<!-- 1. Hero slider -->
<section class="hero" data-slider>
    <?php foreach ($c['hero'] as $i => $h): ?>
        <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>">
            <?= hero_img($h['image'], $h['title'], 'hero-img', $i === 0) ?>
            <div class="hero-overlay"></div>
            <div class="container hero-content">
                <span class="eyebrow"><?= e($h['eyebrow']) ?></span>
                <?php $logo = !empty($h['logo']) && is_file(ROOT . '/assets/img/' . $h['logo']); ?>
                <?php if ($logo): ?><img class="hero-logo" src="<?= e(asset('img/' . $h['logo'])) ?>" alt=""><?php endif; ?>
                <h1<?= $logo ? ' class="sr-only"' : '' ?>><?= e($h['title']) ?></h1>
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

<!-- 3. Profil sales -->
<?php include ROOT . '/pages/partials/sales-card.php'; ?>

<!-- 4. Promo -->
<section class="section bg-soft">
    <div class="container">
        <div class="section-head">
            <div><span class="eyebrow">Promo bulan ini</span><h2>Penawaran Spesial</h2></div>
            <a href="<?= url('promo') ?>" class="link-arrow">Detail promo <?= icon('arrow', 16) ?></a>
        </div>
        <?php foreach (array_slice($c['promos'], 0, 1) as $p): $showTerms = false; ?>
            <?php include ROOT . '/pages/partials/promo-feature.php'; ?>
        <?php endforeach; ?>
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

