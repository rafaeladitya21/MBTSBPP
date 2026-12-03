<?php
/**
 * Simulasi kredit — 3 langkah: pilih mobil & varian → DP → lama cicilan.
 * Hitungan: bunga flat per tahun (default 4,5%). Angka final mengikuti leasing.
 * URL: /simulasi-kredit?model={slug}&harga={harga varian}
 */
$models = data('models');
$selected = find_by_slug($models, $_GET['model'] ?? '') ?? $models[0];
$wantPrice = (int) ($_GET['harga'] ?? 0);

// Data untuk JS: model + varian yang punya harga (kalau belum ada → harga "mulai dari")
$cars = [];
foreach ($models as $m) {
    $vars = array_values(array_filter($m['variants'], fn($v) => !empty($v['price'])));
    usort($vars, fn($a, $b) => $a['price'] <=> $b['price']);
    $cars[] = [
        'slug'     => $m['slug'],
        'name'     => $m['name'],
        'category' => $m['category'],
        'thumb'    => is_file(ROOT . '/assets/img/models/' . $m['slug'] . '/thumb.webp') ? asset('img/models/' . $m['slug'] . '/thumb.webp') : null,
        'variants' => $vars ? array_map(fn($v) => ['name' => $v['name'], 'price' => (int) $v['price']], $vars)
                            : [['name' => 'Mulai dari', 'price' => (int) $m['price']]],
    ];
}
$init = ['model' => $selected['slug'], 'price' => $wantPrice];
$sales = $SITE['sales']['name'];
?>
<section class="page-head credit-head">
    <div class="container">
        <span class="eyebrow">Shopping Tools</span>
        <h1>Simulasi Kredit</h1>
        <p>Hitung perkiraan cicilan bulanan Anda dalam 3 langkah mudah.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container credit" data-credit='<?= e(json_encode(['cars' => $cars, 'init' => $init, 'wa' => $SITE['whatsapp'], 'sales' => $sales])) ?>'>
        <div class="credit-steps">

            <!-- 1. Mobil & varian -->
            <div class="credit-step">
                <div class="step-title"><span class="step-no">1</span><div><h2>Pilih mobil</h2><p>Geser untuk melihat semua model.</p></div></div>
                <div class="car-pick" role="radiogroup" aria-label="Model mobil">
                    <?php foreach ($cars as $c): ?>
                        <button type="button" class="car-opt" role="radio" aria-checked="false" data-car="<?= e($c['slug']) ?>">
                            <span class="car-img"><?php if ($c['thumb']): ?><img src="<?= e($c['thumb']) ?>" alt="" loading="lazy"><?php endif; ?></span>
                            <strong><?= e($c['name']) ?></strong>
                            <small>Mulai <?= rupiah($c['variants'][0]['price']) ?></small>
                        </button>
                    <?php endforeach; ?>
                </div>
                <h3 class="sub-title">Pilih varian</h3>
                <div class="variant-pick" role="radiogroup" aria-label="Varian" data-variants></div>
            </div>

            <!-- 2. DP -->
            <div class="credit-step">
                <div class="step-title"><span class="step-no">2</span><div><h2>Uang muka (DP)</h2><p>Semakin besar DP, semakin ringan cicilannya.</p></div></div>
                <div class="dp-box">
                    <div class="dp-amount"><strong data-dp-amount>Rp0</strong><span class="dp-pct" data-dp-pct>20%</span></div>
                    <input type="range" class="range" min="10" max="60" step="5" value="20" data-dp aria-label="Persentase uang muka">
                    <div class="range-scale"><span>10%</span><span>60%</span></div>
                    <div class="chip-row" data-dp-chips>
                        <?php foreach ([20, 25, 30, 40, 50] as $p): ?><button type="button" class="chip" data-dp-set="<?= $p ?>"><?= $p ?>%</button><?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- 3. Tenor -->
            <div class="credit-step">
                <div class="step-title"><span class="step-no">3</span><div><h2>Lama cicilan</h2><p>Perkiraan cicilan per bulan untuk tiap pilihan.</p></div></div>
                <div class="tenor-pick" role="radiogroup" aria-label="Lama cicilan" data-tenors>
                    <?php foreach ([1, 2, 3, 4, 5] as $y): ?>
                        <button type="button" class="tenor-opt" role="radio" aria-checked="<?= $y === 3 ? 'true' : 'false' ?>" data-tenor="<?= $y * 12 ?>">
                            <strong><?= $y ?> tahun</strong><small><?= $y * 12 ?> bulan</small><span class="tenor-est" data-est>–</span>
                        </button>
                    <?php endforeach; ?>
                </div>
                <details class="credit-adv">
                    <summary><?= icon('settings-2', 16) ?> Pengaturan lanjutan</summary>
                    <label class="field"><span>Bunga flat per tahun</span>
                        <div class="input-suffix"><input class="input" type="number" min="0" max="20" step="0.1" value="4.5" data-rate inputmode="decimal"><span>%</span></div>
                    </label>
                    <p class="muted small">Bunga berbeda tiap leasing & promo. Tanyakan angka terbaru ke sales.</p>
                </details>
            </div>
        </div>

        <!-- Hasil -->
        <aside class="credit-result" id="hasil">
            <div class="result-card">
                <div class="result-car">
                    <img data-r-img alt="">
                    <div><small data-r-cat></small><strong data-r-name></strong></div>
                </div>
                <p class="result-label">Perkiraan cicilan</p>
                <p class="result-monthly"><span data-r-monthly>Rp0</span><small>/bulan</small></p>
                <p class="result-sub" data-r-sub></p>

                <div class="result-bar" aria-hidden="true"><i class="bar-dp" data-bar-dp></i><i class="bar-loan" data-bar-loan></i><i class="bar-int" data-bar-int></i></div>
                <dl class="result-rows">
                    <div><dt><i class="dot dot-dp"></i>Uang muka</dt><dd data-r-dp></dd></div>
                    <div><dt><i class="dot dot-loan"></i>Pokok pinjaman</dt><dd data-r-loan></dd></div>
                    <div><dt><i class="dot dot-int"></i>Total bunga</dt><dd data-r-int></dd></div>
                    <div class="row-total"><dt>Harga OTR</dt><dd data-r-price></dd></div>
                </dl>

                <a class="btn btn-primary btn-block btn-lg" target="_blank" rel="noopener" data-r-wa><?= icon('chat', 18) ?> Ajukan via WhatsApp</a>
                <a href="<?= url('test-drive') ?>" class="btn btn-ghost-light btn-block">Jadwalkan Test Drive</a>
                <p class="result-note">*Simulasi, belum termasuk asuransi & biaya administrasi. Angka final mengikuti ketentuan leasing.</p>
            </div>
        </aside>
    </div>

    <!-- Bar ringkas di HP -->
    <a href="#hasil" class="credit-mbar" data-mbar>
        <span><small>Cicilan</small><strong data-m-monthly>Rp0</strong><small data-m-sub></small></span>
        <span class="btn btn-primary btn-sm">Lihat rincian</span>
    </a>
</section>
