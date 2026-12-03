<?php
$all = data('models');
$m = find_by_slug($all, $slug) ?? not_found();
$title = 'Mitsubishi ' . $m['name'];
$dir = 'models/' . $m['slug'] . '/';
$wa = 'https://wa.me/' . $SITE['whatsapp'] . '?text=' . rawurlencode('Halo, saya ingin info harga & promo Mitsubishi ' . $m['name']);

// Galeri: hanya foto gallery-* yang sudah ada. Kalau belum ada, bagian galeri disembunyikan.
$gallery = array_map(fn($f) => $dir . basename($f), glob(ROOT . '/assets/img/' . $dir . 'gallery-*.{jpg,jpeg,png,webp}', GLOB_BRACE));
natsort($gallery);

// Sorotan fitur: kalau belum diisi, tampil contoh agar tata letak terlihat
$highlights = $m['highlights'];
$hlPlaceholder = !$highlights;
if ($hlPlaceholder) {
    foreach (['Eksterior', 'Interior', 'Keselamatan', 'Teknologi'] as $g) {
        $highlights[] = ['group' => $g, 'title' => "Fitur $g", 'text' => "Isi sorotan fitur di data/models/{$m['slug']}.php bagian 'highlights'."];
    }
}
$hlGroups = array_values(array_unique(array_column($highlights, 'group')));

$others = array_filter($all, fn($x) => $x['slug'] !== $m['slug']);

/* ---------- Konfigurator Varian x Warna ----------
 * Foto dicari berurutan:
 *   1. models/{slug}/warna/{varian}/{warna}.webp  (khusus varian, mis. velg/bodykit beda)
 *   2. models/{slug}/warna/{warna}.webp           (umum, dipakai semua varian)
 *   3. models/{slug}/thumb.webp                    (cadangan)
 */
$hasVariants = (bool) $m['variants'];
$variants = $hasVariants ? $m['variants'] : [['key' => 'standar', 'name' => $m['name'], 'price' => $m['price'], 'colors' => null]];
$colors = $m['colors'] ?: [['key' => 'standar', 'name' => '', 'hex' => '#ccc', 'extra' => 0]];
$exists = fn($p) => is_file(ROOT . '/assets/img/' . $p);
$images = [];
foreach ($variants as $v) {
    foreach ($colors as $c) {
        $found = null;
        foreach ([$dir . "warna/{$v['key']}/{$c['key']}.webp", $dir . "warna/{$c['key']}.webp"] as $p) {
            if ($exists($p)) { $found = ['src' => asset('img/' . $p), 'exact' => true]; break; }
        }
        // cadangan: foto utama, ditandai agar muncul keterangan "foto warna belum tersedia"
        if (!$found && $exists($dir . 'thumb.webp')) $found = ['src' => asset('img/' . $dir . 'thumb.webp'), 'exact' => false];
        $images[$v['key']][$c['key']] = $found;
    }
}
$config = [
    'variants' => array_map(fn($v) => ['key' => $v['key'], 'name' => $v['name'], 'price' => $v['price'], 'colors' => $v['colors'], 'features' => $v['features'] ?? []], $variants),
    'colors'   => array_map(fn($c) => ['key' => $c['key'], 'name' => $c['name'], 'extra' => (int) $c['extra']], $colors),
    'images'   => $images,
    'path'     => 'assets/img/' . $dir . 'warna/',
];
$notes = array_merge(['Harga OTR Balikpapan, dapat berubah sewaktu-waktu.'], $m['notes'], ['Untuk informasi harga terkini silakan hubungi sales kami.']);

$sections = ['varian' => 'Varian', 'ringkasan' => 'Ringkasan', 'fitur' => 'Fitur', 'galeri' => 'Galeri', 'harga' => 'Harga', 'spesifikasi' => 'Spesifikasi'];
if (!$gallery) unset($sections['galeri']);
// warna latar selang-seling tetap rapi walau galeri disembunyikan
[$bgHarga, $bgSpek] = $gallery ? ['', 'bg-soft'] : ['bg-soft', ''];
$hasHero = is_file(ROOT . '/assets/img/' . $dir . 'hero.jpg');
$hasThumb = is_file(ROOT . '/assets/img/' . $dir . 'thumb.webp');
?>

<!-- Hero -->
<section class="model-hero<?= !$hasHero && $hasThumb ? ' has-car' : '' ?>">
    <?php if ($hasHero || !$hasThumb): ?>
        <?= img($dir . 'hero.jpg', $m['name'], 'hero-img') ?>
        <div class="hero-overlay"></div>
    <?php else: /* belum ada hero.jpg: tampilkan foto mobil di sisi kanan */ ?>
        <div class="hero-car"><img src="<?= e(asset('img/' . $dir . 'thumb.webp')) ?>" alt="Mitsubishi <?= e($m['name']) ?>"></div>
    <?php endif; ?>
    <div class="container hero-content">
        <span class="eyebrow"><?= e($m['category']) ?></span>
        <h1><span class="hero-brand">Mitsubishi</span> <?= e($m['name']) ?></h1>
        <p><?= e($m['tagline']) ?></p>
        <div class="hero-facts">
            <div><small>Mulai dari</small><strong><?= rupiah($m['price']) ?></strong></div>
            <div><small>DP mulai</small><strong><?= $m['dp'] ? e($m['dp']) : 'Hubungi kami' ?></strong></div>
            <?php if ($m['promo']): ?><span class="promo-tag on-dark"><?= e($m['promo']) ?></span><?php endif; ?>
        </div>
        <div class="btn-row">
            <a href="<?= url('simulasi-kredit?model=' . $m['slug']) ?>" class="btn btn-primary">Simulasi Kredit</a>
            <a href="<?= url('test-drive?model=' . $m['slug']) ?>" class="btn btn-light">Test Drive</a>
        </div>
    </div>
</section>

<!-- Sub navigasi -->
<nav class="subnav" data-subnav>
    <div class="container subnav-inner">
        <strong class="subnav-title"><?= e($m['name']) ?></strong>
        <div class="subnav-links">
            <?php foreach ($sections as $id => $label): ?><a href="#<?= $id ?>"><?= $label ?></a><?php endforeach; ?>
        </div>
        <div class="btn-row">
            <a href="<?= url('bandingkan?a=' . $m['slug']) ?>" class="btn btn-outline btn-sm hide-mobile">Bandingkan</a>
            <a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Tanya Harga</a>
        </div>
    </div>
</nav>

<!-- Varian & Warna (konfigurator) -->
<section class="section configurator" id="varian" data-config='<?= e(json_encode($config)) ?>'>
    <div class="container config-grid">
        <div class="config-colors">
            <h3>Pilihan Warna</h3>
            <div class="swatch-row">
                <?php foreach ($colors as $i => $c): ?>
                    <button type="button" class="swatch-sq<?= $i ? '' : ' is-active' ?>" style="--c:<?= e($c['hex']) ?>" data-color="<?= e($c['key']) ?>" title="<?= e($c['name']) ?>" aria-label="<?= e($c['name']) ?>"></button>
                <?php endforeach; ?>
            </div>
            <p class="config-color-name" data-color-name><?= e($colors[0]['name']) ?></p>
            <p class="config-color-extra" data-color-extra hidden></p>
        </div>

        <div class="config-stage">
            <div class="config-img">
                <img data-config-img alt="Mitsubishi <?= e($m['name']) ?>" hidden>
                <div class="ph" data-config-ph><span></span></div>
            </div>
            <p class="config-photo-note" data-photo-note hidden>Foto untuk warna ini segera tersedia</p>
            <p class="config-variant-name" data-variant-name></p>
            <p class="config-price" data-config-price></p>
            <div class="config-features" data-config-features hidden></div>
        </div>

        <div class="config-variants">
            <h3>Pilihan Varian</h3>
            <?php if ($hasVariants): ?>
                <div class="variant-list">
                    <?php foreach ($variants as $i => $v):
                        $thumb = $images[$v['key']][$colors[0]['key']]['src'] ?? null; ?>
                        <button type="button" class="variant-item<?= $i ? '' : ' is-active' ?>" data-variant="<?= e($v['key']) ?>">
                            <span class="variant-thumb"><?php if ($thumb): ?><img src="<?= e($thumb) ?>" alt=""><?php endif; ?></span>
                            <span class="variant-name"><?= e($v['name']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="muted small">Daftar varian & harga lengkap bisa ditanyakan langsung ke sales kami.</p>
                <a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Minta Price List</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <ul class="config-notes">
            <?php foreach ($notes as $n): ?><li>*<?= e($n) ?></li><?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- Ringkasan -->
<section class="section bg-soft" id="ringkasan">
    <div class="container overview">
        <div>
            <span class="eyebrow">Mitsubishi <?= e($m['name']) ?></span>
            <h2><?= e($m['tagline']) ?></h2>
            <p class="lead muted"><?= e($m['intro']) ?></p>
        </div>
        <dl class="overview-specs">
            <?php foreach ($m['specs'] as $k => $v): ?>
                <div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<!-- Fitur -->
<section class="section" id="fitur">
    <div class="container">
        <div class="section-head">
            <div><h2>Sorotan Fitur</h2></div>
        </div>
        <div class="tabs" data-tabs="fitur">
            <button class="tab is-active" data-filter="all">Semua</button>
            <?php foreach ($hlGroups as $g): ?><button class="tab" data-filter="<?= e($g) ?>"><?= e($g) ?></button><?php endforeach; ?>
        </div>
        <div class="grid-3" data-tabs-target="fitur">
            <?php foreach ($highlights as $i => $h): ?>
                <?php $fImg = $dir . 'fitur-' . ($i + 1) . '.jpg'; $fHas = is_file(ROOT . '/assets/img/' . $fImg); ?>
                <div class="feature-card<?= $hlPlaceholder ? ' is-placeholder' : '' ?><?= $fHas ? '' : ' no-img' ?>" data-cat="<?= e($h['group']) ?>">
                    <?php if ($fHas): ?><?= img($fImg, $h['title'], 'ratio-feature') ?><?php endif; ?>
                    <small class="eyebrow"><?= e($h['group']) ?></small>
                    <h3><?= e($h['title']) ?></h3>
                    <p><?= e($h['text']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($m['video']): ?>
<section class="section pt-0">
    <div class="container">
        <div class="video-wrap">
            <iframe src="https://www.youtube-nocookie.com/embed/<?= e($m['video']) ?>" title="Video <?= e($m['name']) ?>" loading="lazy" allowfullscreen></iframe>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($gallery): ?>
<!-- Galeri -->
<section class="section bg-soft" id="galeri">
    <div class="container">
        <h2>Galeri</h2>
        <div class="gallery" data-lightbox>
            <?php foreach (array_values($gallery) as $i => $g): ?>
                <button class="gallery-item<?= $i === 0 ? ' is-large' : '' ?>" data-full="<?= e(asset('img/' . $g)) ?>">
                    <?= img($g, $m['name'] . ' galeri ' . ($i + 1), 'ratio-video') ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Harga -->
<section class="section <?= $bgHarga ?>" id="harga">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Harga & Promo</h2>
                <p>Harga OTR Balikpapan, dapat berubah sewaktu-waktu.</p>
            </div>
        </div>

            <div class="price-panel">
                <div class="price-panel-main">
                    <small class="muted">Mitsubishi <?= e($m['name']) ?> — mulai dari</small>
                    <p class="price xl"><?= rupiah($m['price']) ?></p>
                    <?php if ($m['promo']): ?><p class="promo-tag"><?= e($m['promo']) ?></p><?php endif; ?>
                </div>
                <dl class="price-panel-terms">
                    <div><dt>DP mulai</dt><dd><?= $m['dp'] ? e($m['dp']) : 'Hubungi kami' ?></dd></div>
                    <div><dt>Cicilan</dt><dd><?= $m['installment'] ? e($m['installment']) . '/bln' : 'Call' ?></dd></div>
                    <div><dt>Varian & harga lengkap</dt><dd>Tanyakan ke sales kami</dd></div>
                </dl>
                <div class="price-panel-actions">
                    <a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-block">Minta Price List via WhatsApp</a>
                    <a href="<?= url('simulasi-kredit?model=' . $m['slug']) ?>" class="btn btn-outline btn-block">Simulasi Kredit</a>
                </div>
            </div>
    </div>
</section>

<!-- Spesifikasi -->
<section class="section <?= $bgSpek ?>" id="spesifikasi">
    <div class="container narrow">
        <h2>Spesifikasi</h2>
        <?php if ($m['spec_full']): ?>
            <div class="accordion">
                <?php $first = true; foreach ($m['spec_full'] as $group => $rows): ?>
                    <details<?= $first ? ' open' : '' ?>>
                        <summary><?= e($group) ?><?= icon('chevron', 18) ?></summary>
                        <table class="table">
                            <?php foreach ($rows as $k => $v): ?><tr><th><?= e($k) ?></th><td><?= e($v) ?></td></tr><?php endforeach; ?>
                        </table>
                    </details>
                <?php $first = false; endforeach; ?>
            </div>
        <?php else: ?>
            <table class="table">
                <tr><th>Kategori</th><td><?= e($m['category']) ?></td></tr>
                <?php foreach ($m['specs'] as $k => $v): ?><tr><th><?= e($k) ?></th><td><?= e($v) ?></td></tr><?php endforeach; ?>
            </table>
            <p class="muted small mt">Spesifikasi lengkap tersedia di brosur atau hubungi sales kami.</p>
        <?php endif; ?>
        <div class="btn-row mt">
            <a href="<?= url('brosur?model=' . $m['slug']) ?>" class="btn btn-outline"><?= icon('file', 18) ?> Unduh Brosur</a>
            <a href="<?= url('bandingkan?a=' . $m['slug']) ?>" class="btn btn-ghost">Bandingkan dengan model lain</a>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-band">
    <div class="container cta-band-inner">
        <div>
            <h2>Tertarik dengan Mitsubishi <?= e($m['name']) ?>?</h2>
            <p>Dapatkan penawaran terbaik dan jadwalkan test drive di dealer kami.</p>
        </div>
        <div class="btn-row">
            <a href="<?= url('test-drive?model=' . $m['slug']) ?>" class="btn btn-light">Jadwalkan Test Drive</a>
            <a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-outline-light">Chat WhatsApp</a>
        </div>
    </div>
</section>

<!-- Model lainnya -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <div><h2>Model Lainnya</h2></div>
            <a href="<?= url('model') ?>" class="link-arrow">Lihat katalog <?= icon('arrow', 16) ?></a>
        </div>
        <div class="carousel" data-carousel>
            <button class="carousel-btn prev" aria-label="Sebelumnya"><?= icon('left') ?></button>
            <div class="carousel-track">
                <?php foreach ($others as $m) include ROOT . '/pages/partials/model-card.php'; ?>
            </div>
            <button class="carousel-btn next" aria-label="Berikutnya"><?= icon('right') ?></button>
        </div>
    </div>
</section>

<!-- Lightbox galeri -->
<div class="lightbox" data-lightbox-view hidden>
    <button class="icon-btn lightbox-close" data-lightbox-close aria-label="Tutup"><?= icon('close', 24) ?></button>
    <button class="icon-btn lightbox-nav prev" data-lightbox-prev aria-label="Sebelumnya"><?= icon('left', 28) ?></button>
    <img alt="">
    <button class="icon-btn lightbox-nav next" data-lightbox-next aria-label="Berikutnya"><?= icon('right', 28) ?></button>
</div>
