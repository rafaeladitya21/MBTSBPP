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
 *   3. warna yang sama dari varian terdekat        (mis. 55 Anniversary → Ultimate Premium; ditandai "belum persis")
 *   4. models/{slug}/thumb.webp                    (cadangan terakhir)
 */
$hasVariants = (bool) $m['variants'];
$variants = $hasVariants ? $m['variants'] : [['key' => 'standar', 'name' => $m['name'], 'price' => $m['price'], 'colors' => null]];
$colors = $m['colors'] ?: [['key' => 'standar', 'name' => '', 'hex' => '#ccc', 'extra' => 0]];
$exists = fn($p) => is_file(ROOT . '/assets/img/' . $p);
$images = [];
foreach ($variants as $vi => $v) {
    // varian lain diurutkan dari yang paling dekat posisinya dengan varian ini
    $near = array_keys($variants);
    usort($near, fn($a, $b) => abs($a - $vi) <=> abs($b - $vi) ?: $a <=> $b);
    foreach ($colors as $c) {
        $found = null;
        foreach ([$dir . "warna/{$v['key']}/{$c['key']}.webp", $dir . "warna/{$c['key']}.webp"] as $p) {
            if ($exists($p)) { $found = ['src' => asset('img/' . $p), 'exact' => true]; break; }
        }
        // pinjam foto warna yang sama dari varian terdekat, agar warna tetap bisa diganti
        if (!$found) {
            foreach ($near as $ni) {
                if ($ni === $vi) continue;
                $p = $dir . "warna/{$variants[$ni]['key']}/{$c['key']}.webp";
                if ($exists($p)) { $found = ['src' => asset('img/' . $p), 'exact' => false, 'note' => 'Ilustrasi warna dari varian ' . $variants[$ni]['name'] . ', detail varian ini bisa sedikit berbeda']; break; }
            }
        }
        // cadangan: foto utama, ditandai agar muncul keterangan "foto warna belum tersedia"
        if (!$found && $exists($dir . 'thumb.webp')) $found = ['src' => asset('img/' . $dir . 'thumb.webp'), 'exact' => false, 'note' => 'Foto untuk warna ini segera tersedia'];
        $images[$v['key']][$c['key']] = $found;
    }
}
// Selisih harga: varian "... Premium (Package)" dibanding versi biasanya (HEV Premium Package → HEV),
// varian lain dibanding varian setingkat di bawahnya. Varian termurah tidak diberi selisih.
$priceDiff = function (array $v) use ($variants): ?array {
    if (!$v['price']) return null;
    $byName = [];
    foreach ($variants as $o) if ($o['price']) $byName[strtolower($o['name'])] = $o;
    $baseName = strtolower(trim(preg_replace('/\s*premium(\s+package)?$/i', '', $v['name'])));
    $base = $baseName !== strtolower($v['name']) ? ($byName[$baseName] ?? null) : null;
    if (!$base) {
        foreach ($variants as $o) {
            if ($o['price'] && $o['price'] < $v['price'] && (!$base || $o['price'] > $base['price'])) $base = $o;
        }
    }
    return $base && $base['price'] < $v['price'] ? ['amount' => $v['price'] - $base['price'], 'from' => $base['name']] : null;
};
$config = [
    'variants' => array_map(fn($v) => ['key' => $v['key'], 'name' => $v['name'], 'price' => $v['price'], 'colors' => $v['colors'], 'features' => $v['features'] ?? [], 'diff' => $priceDiff($v)], $variants),
    'colors'   => array_map(fn($c) => ['key' => $c['key'], 'name' => $c['name'], 'extra' => (int) $c['extra']], $colors),
    'images'   => $images,
    'path'     => 'assets/img/' . $dir . 'warna/',
];
$notes = array_merge(['Harga OTR Balikpapan, dapat berubah sewaktu-waktu.'], $m['notes'], ['Untuk informasi harga terkini silakan hubungi sales kami.']);

// Pratinjau 360°: frame eksterior (assets/img/models/{slug}/360/) dan/atau panorama interior (data/360.php)
$p360frames = glob(ROOT . '/assets/img/' . $dir . '360/*.webp') ?: [];
sort($p360frames);
$p360src = (require ROOT . '/data/360.php')[$m['slug']] ?? [];
$has360 = $p360frames || !empty($p360src['interior']);
$sections = ['varian' => 'Varian', 'ringkasan' => 'Ringkasan', 'pratinjau' => '360°', 'fitur' => 'Fitur', 'galeri' => 'Galeri', 'harga' => 'Harga', 'spesifikasi' => 'Spesifikasi'];
if (!$gallery) unset($sections['galeri']);
if (!$has360) unset($sections['pratinjau']);
// warna latar selang-seling tetap rapi walau galeri disembunyikan
[$bgHarga, $bgSpek] = $gallery ? ['', 'bg-soft'] : ['bg-soft', ''];
$hasHero = is_file(ROOT . '/assets/img/' . $dir . 'hero.jpg');
$hasThumb = is_file(ROOT . '/assets/img/' . $dir . 'thumb.webp');
// Logo model (logo-white.* untuk hero gelap, logo.* untuk hero terang), dari situs resmi
$logoName = $hasHero || !$hasThumb ? 'logo-white' : 'logo';
$logoFile = (glob(ROOT . '/assets/img/' . $dir . $logoName . '.{webp,png,svg}', GLOB_BRACE) ?: [null])[0];
?>

<!-- Hero -->
<section class="model-hero<?= !$hasHero && $hasThumb ? ' has-car' : '' ?>">
    <?php if ($hasHero || !$hasThumb): ?>
        <?= hero_img($dir . 'hero.jpg', 'Mitsubishi ' . $m['name'], 'hero-img', true) ?>
        <div class="hero-overlay"></div>
    <?php else: /* belum ada hero.jpg: tampilkan foto mobil di sisi kanan */ ?>
        <div class="hero-car"><img src="<?= e(asset('img/' . $dir . 'thumb.webp')) ?>" alt="Mitsubishi <?= e($m['name']) ?>"></div>
    <?php endif; ?>
    <div class="container hero-content">
        <span class="eyebrow"><?= e($m['category']) ?></span>
        <?php if ($logoFile): ?>
            <img class="hero-logo" src="<?= e(asset('img/' . $dir . basename($logoFile))) ?>" alt="">
        <?php endif; ?>
        <h1<?= $logoFile ? ' class="sr-only"' : '' ?>><span class="hero-brand">Mitsubishi</span> <?= e($m['name']) ?></h1>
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
            <p class="config-price-diff" data-price-diff hidden></p>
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
                            <?php if (preg_match('/premium/i', $v['name'])): /* varian premium: mahkota di atas huruf pertama */ ?>
                                <span class="variant-name is-premium"><span class="crown-letter"><?= e(mb_substr($v['name'], 0, 1)) ?><i class="crown" aria-hidden="true"><?= icon('crown', 14, 2) ?></i></span><?= e(mb_substr($v['name'], 1)) ?></span>
                            <?php else: ?>
                                <span class="variant-name"><?= e($v['name']) ?></span>
                            <?php endif; ?>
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
<?php
// Ikon default per kelompok (bisa ditimpa dengan 'icon' => 'nama-ikon-lucide' di data)
$groupIcons = ['Eksterior' => 'car-front', 'Interior' => 'armchair', 'Performa' => 'gauge', 'Keselamatan' => 'shield-check',
               'Hybrid' => 'leaf', 'Teknologi' => 'monitor-smartphone', 'Kenyamanan' => 'sofa', 'Off-Road' => 'mountain',
               'Kapasitas' => 'package', 'Efisiensi' => 'fuel', 'Perawatan' => 'wrench'];
$carShot = $hasThumb ? $dir . 'thumb.webp' : null;
// Fitur resmi (gambar & teks dari situs Mitsubishi Motors Indonesia), dibuat oleh skrip -> data/fitur/{slug}.php
$fiturFile = ROOT . '/data/fitur/' . $m['slug'] . '.php';
$fitur = is_file($fiturFile) ? require $fiturFile : null;
$fImgUrl = fn(?string $p) => $p ? asset('img/' . $p) : null;

/* ---------- Pratinjau 360° (hanya tampilan 360° asli, tanpa foto pengganti) ----------
 * Eksterior: frame putar 360° di assets/img/models/{slug}/360/ (viewer sendiri, bisa digeser).
 * Interior : panorama kabin resmi (data/360.php), dimuat saat tombol "Masuk ke kabin" ditekan.
 * Model tanpa keduanya (mis. L100 EV) tidak menampilkan bagian ini. ($p360frames & $p360src: lihat atas) */
$p360 = [];
if ($p360frames) {
    // 360/NN.webp = HD (laptop/PC & layar penuh), 360/m/NN.webp = versi ringan untuk HP (dipilih otomatis oleh JS)
    $p360url = fn(string $sub) => array_map(fn($f) => asset('img/' . $dir . '360/' . $sub . basename($f)), $p360frames);
    $p360small = count(glob(ROOT . '/assets/img/' . $dir . '360/m/*.webp') ?: []) === count($p360frames);
    $p360['ext'] = ['kind' => 'spin', 'frames' => $p360url(''), 'small' => $p360small ? $p360url('m/') : null,
                    'w' => getimagesize($p360frames[0])[0] ?? 1600];
}
if (!empty($p360src['interior'])) {
    // poster: foto fitur interior yang memperlihatkan kabin (bukan close-up kecil seperti kunci atau port USB)
    $int = [];
    foreach ($fitur['details'] ?? [] as $g) {
        if (strcasecmp($g['group'], 'Interior') === 0) $int = array_values(array_filter($g['items'], fn($it) => $it['image']));
    }
    $poster = $int[0]['image'] ?? null;
    foreach (['/^interior|dasbor/i', '/kabin (lebih|luas)/i', '/audio display|head unit/i'] as $re) {
        $hit = array_values(array_filter($int, fn($it) => preg_match($re, $it['title'])));
        if ($hit) { $poster = $hit[0]['image']; break; }
    }
    $p360['int'] = ['kind' => 'pano', 'src' => $p360src['interior'], 'poster' => $fImgUrl($poster)];
}
$p360first = array_key_first($p360);
$p360name = ['ext' => ['Eksterior', 'car-front'], 'int' => ['Interior', 'armchair']];
?>

<?php if ($p360): ?>
<!-- Pratinjau 360° -->
<section class="section p360" id="pratinjau" data-p360>
    <div class="container">
        <header class="p360-head">
            <div>
                <span class="eyebrow">Pratinjau 360°</span>
                <h2>Jelajahi Setiap Sudut.</h2>
            </div>
            <p>Nikmati kebebasan melihat <?= e($m['name']) ?> dari berbagai sudut dengan tampilan 360 derajat yang penuh detail, seolah Anda sedang berdiri di showroom.</p>
        </header>

        <div class="p360-stage" data-p360-stage>
            <div class="p360-seg" role="tablist" aria-label="Pilih tampilan">
                <i class="p360-seg-ind" aria-hidden="true"></i>
                <?php foreach ($p360 as $k => $v): $on = $k === $p360first; ?>
                    <button type="button" class="p360-tab<?= $on ? ' is-on' : '' ?>" role="tab" aria-selected="<?= $on ? 'true' : 'false' ?>" data-p360-tab="<?= $k ?>">
                        <?= icon($p360name[$k][1], 17) ?><b><?= $p360name[$k][0] ?></b><small>360°</small>
                    </button>
                <?php endforeach; ?>
            </div>
            <button type="button" class="p360-full" data-p360-full aria-label="Layar penuh"><?= icon('maximize-2', 18) ?><?= icon('minimize-2', 18) ?></button>

            <?php foreach ($p360 as $k => $v): $on = $k === $p360first; ?>
                <div class="p360-view is-<?= $v['kind'] ?><?= $on ? ' is-on' : '' ?>" data-p360-view="<?= $k ?>" role="tabpanel"<?= $on ? '' : ' hidden' ?>>
                    <?php if ($v['kind'] === 'spin'): ?>
                        <div class="p360-spin" data-p360-spin='<?= e(json_encode($v['frames'])) ?>'<?= $v['small'] ? " data-p360-small='" . e(json_encode($v['small'])) . "'" : '' ?> tabindex="0" role="slider"
                             aria-label="Putar <?= e($m['name']) ?> 360 derajat" aria-valuemin="0" aria-valuemax="359" aria-valuenow="0">
                            <img src="<?= e($v['frames'][0]) ?>"<?= $v['small'] ? ' srcset="' . e($v['small'][0]) . ' 960w, ' . e($v['frames'][0]) . ' ' . (int) $v['w'] . 'w" sizes="(max-width: 860px) 94vw, 1000px"' : '' ?> alt="<?= e($m['name']) ?> tampak 360 derajat" draggable="false" decoding="async">
                        </div>
                        <div class="p360-ruler" aria-hidden="true"><i data-p360-prog></i></div>
                        <div class="p360-angle" aria-hidden="true">
                            <span class="p360-dial"><i></i></span>
                            <span><b data-p360-deg>000°</b><small class="p360-lbl">Sudut pandang</small><small class="p360-lbl-hint">Geser untuk memutar</small></span>
                        </div>
                        <span class="p360-hint" aria-hidden="true"><?= icon('move-horizontal', 16) ?> Geser untuk memutar</span>
                        <div class="p360-steps">
                            <button type="button" data-p360-step="-1" aria-label="Putar ke kiri"><?= icon('rotate-ccw', 17) ?></button>
                            <button type="button" data-p360-step="1" aria-label="Putar ke kanan"><?= icon('rotate-cw', 17) ?></button>
                        </div>

                    <?php elseif ($v['kind'] === 'pano'): ?>
                        <div class="p360-pano" data-p360-pano="<?= e($v['src']) ?>">
                            <?php if ($v['poster']): ?><img class="p360-poster" src="<?= e($v['poster']) ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
                            <button type="button" class="p360-enter" data-p360-enter>
                                <span class="p360-enter-ico"><?= icon('rotate-3d', 26) ?></span>
                                <b>Masuk ke kabin</b>
                                <small>Panorama 360° interaktif</small>
                            </button>
                            <span class="p360-spinner" aria-hidden="true"></span>
                        </div>

                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="p360-src">Tampilan 360°: Mitsubishi Motors Indonesia. Warna dan perlengkapan dapat berbeda per varian.</p>
    </div>
</section>
<?php endif; ?>
<?php if ($fitur && $fitur['highlights']):
    $hls = $fitur['highlights']; $nHl = count($hls); ?>
<section class="hl" id="fitur" data-hl style="--n:<?= $nHl ?>">
    <div class="hl-track">
        <div class="hl-stage">
            <div class="hl-bgs" aria-hidden="true">
                <?php foreach ($hls as $i => $h):
                    $bg = $fitur['backgrounds'][$i] ?? end($fitur['backgrounds']) ?: ['desktop' => null, 'mobile' => null]; ?>
                    <picture class="hl-bg<?= $i === 0 ? ' is-on' : '' ?><?= $h['image'] ? '' : ' is-hero' ?>" data-i="<?= $i ?>">
                        <?php if ($bg['mobile']): ?><source media="(max-width: 899px)" srcset="<?= e($fImgUrl($bg['mobile'])) ?>"><?php endif; ?>
                        <?php if ($bg['desktop']): ?><img src="<?= e($fImgUrl($bg['desktop'])) ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
                    </picture>
                <?php endforeach; ?>
                <span class="hl-veil"></span>
            </div>

            <div class="container hl-inner">
                <div class="hl-copy">
                    <span class="hl-kicker"><?= e($m['name']) ?> <i></i> Sorotan</span>
                    <div class="hl-texts">
                        <?php foreach ($hls as $i => $h): ?>
                            <article class="hl-text<?= $i === 0 ? ' is-on' : '' ?>" data-i="<?= $i ?>">
                                <small><?= e($h['group']) ?></small>
                                <h2><?= e($h['title']) ?></h2>
                                <p><?= e($h['text']) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <ol class="hl-steps" role="tablist" aria-label="Sorotan <?= e($m['name']) ?>">
                        <?php foreach ($hls as $i => $h): ?>
                            <li><button type="button" class="hl-step<?= $i === 0 ? ' is-on' : '' ?>" data-i="<?= $i ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>">
                                <b><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></b><span><?= e($h['title']) ?></span><em><i></i></em>
                            </button></li>
                        <?php endforeach; ?>
                    </ol>
                </div>
                <div class="hl-media">
                    <?php foreach ($hls as $i => $h): if (!$h['image']) continue; ?>
                        <picture class="hl-img<?= $i === 0 ? ' is-on' : '' ?>" data-i="<?= $i ?>">
                            <?php if ($h['image_m']): ?><source media="(max-width: 899px)" srcset="<?= e($fImgUrl($h['image_m'])) ?>"><?php endif; ?>
                            <img src="<?= e($fImgUrl($h['image'])) ?>" alt="<?= e($h['title']) ?>" loading="lazy" decoding="async">
                        </picture>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($fitur['details']):
    $fdTotal = array_sum(array_map(fn($g) => count($g['items']), $fitur['details'])); ?>
<section class="section fd" data-fd>
    <div class="container">
        <div class="fd-head">
            <div>
                <span class="eyebrow">Detail Fitur</span>
                <h2>Lihat setiap detail <?= e($m['name']) ?></h2>
                <p><?= $fdTotal ?> fitur dari eksterior sampai keamanan. Geser untuk melihat lainnya.</p>
            </div>
            <div class="fd-tabs" role="tablist">
                <?php foreach ($fitur['details'] as $gi => $g): ?>
                    <button type="button" class="fd-tab<?= $gi === 0 ? ' is-active' : '' ?>" data-fd-tab="<?= $gi ?>" role="tab" aria-selected="<?= $gi === 0 ? 'true' : 'false' ?>">
                        <?= e($g['group']) ?> <sup><?= count($g['items']) ?></sup>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php foreach ($fitur['details'] as $gi => $g): ?>
            <div class="fd-panel" data-fd-panel="<?= $gi ?>" role="tabpanel"<?= $gi ? ' hidden' : '' ?>>
                <div class="fd-rail" data-fd-rail>
                    <?php foreach ($g['items'] as $ii => $it): ?>
                        <article class="fd-card">
                            <figure>
                                <?php if ($it['image']): ?><img src="<?= e($fImgUrl($it['image'])) ?>" alt="<?= e($it['title']) ?>" loading="lazy" decoding="async"><?php endif; ?>
                                <?php if ($it['new']): ?><span class="fd-new">Baru</span><?php endif; ?>
                            </figure>
                            <div class="fd-body">
                                <span class="fd-no"><?= str_pad($ii + 1, 2, '0', STR_PAD_LEFT) ?></span>
                                <h3><?= e($it['title']) ?></h3>
                                <?php if ($it['text']): ?><p><?= e($it['text']) ?></p><?php endif; ?>
                                <?php if ($it['note']): ?><small><?= e($it['note']) ?></small><?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="fd-ctrl">
            <div class="fd-bar"><i data-fd-bar></i></div>
            <span class="fd-count" data-fd-count>01 / 01</span>
            <button type="button" class="fd-nav" data-fd-prev aria-label="Sebelumnya"><?= icon('chevron-left', 20) ?></button>
            <button type="button" class="fd-nav" data-fd-next aria-label="Berikutnya"><?= icon('chevron-right', 20) ?></button>
        </div>
        <p class="fd-src">Foto &amp; keterangan fitur: Mitsubishi Motors Indonesia. Ketersediaan fitur bisa berbeda per varian, tanyakan langsung ke sales.</p>
    </div>
</section>
<?php endif; ?>

<?php else: ?>
<section class="section feat-sec" id="fitur">
    <div class="container">
        <div class="feat-head">
            <div>
                <span class="eyebrow">Sorotan Fitur</span>
                <h2>Kenapa <?= e($m['name']) ?>?</h2>
                <p><?= e($m['tagline']) ?></p>
            </div>
            <div class="tabs feat-tabs" data-tabs="fitur">
                <button class="tab is-active" data-filter="all">Semua</button>
                <?php foreach ($hlGroups as $g): ?><button class="tab" data-filter="<?= e($g) ?>"><?= e($g) ?></button><?php endforeach; ?>
            </div>
        </div>
        <div class="feat-grid" data-tabs-target="fitur" data-feat>
            <?php foreach ($highlights as $i => $h):
                $fImg = $dir . 'fitur-' . ($i + 1) . '.jpg';
                $fHas = is_file(ROOT . '/assets/img/' . $fImg);
                $ico = $h['icon'] ?? ($groupIcons[$h['group']] ?? 'sparkles'); ?>
                <article class="feat-card rv<?= $i === 0 ? ' is-lead' : '' ?><?= $fHas ? ' has-img' : '' ?><?= $hlPlaceholder ? ' is-placeholder' : '' ?>" data-cat="<?= e($h['group']) ?>" style="--i:<?= $i ?>">
                    <?php if ($fHas): ?>
                        <?= img($fImg, $h['title'], 'feat-bg') ?>
                    <?php elseif ($carShot): /* hanya tampil di kartu besar */ ?>
                        <img class="feat-car" src="<?= e(asset('img/' . $carShot)) ?>" alt="" loading="lazy">
                    <?php endif; ?>
                    <span class="feat-glow" aria-hidden="true"></span>
                    <div class="feat-top">
                        <span class="feat-ico"><?= icon($ico, 22, 1.8) ?></span>
                        <span class="feat-no"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    <div class="feat-body">
                        <small class="feat-group"><?= e($h['group']) ?></small>
                        <h3><?= e($h['title']) ?></h3>
                        <p><?= e($h['text']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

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
                    <div><dt>Cicilan</dt><dd><?= $m['installment'] ? e($m['installment']) . '/bln' : 'Tanya sales' ?></dd></div>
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
