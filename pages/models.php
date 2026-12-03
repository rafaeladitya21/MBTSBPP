<?php
$models = data('models');
$categories = array_values(array_unique(array_column($models, 'category')));
$compare = true;
?>
<section class="page-head">
    <div class="container">
        <h1>Katalog Mobil</h1>
        <p>Harga OTR, DP ringan, dan promo spesial setiap bulan. Pilih model untuk melihat detail atau simulasi kredit.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="catalog-bar">
            <div class="tabs" data-tabs="models">
                <button class="tab is-active" data-filter="all">Semua <span class="tab-count"><?= count($models) ?></span></button>
                <?php foreach ($categories as $cat):
                    $n = count(array_filter($models, fn($x) => $x['category'] === $cat)); ?>
                    <button class="tab" data-filter="<?= e($cat) ?>"><?= e($cat) ?> <span class="tab-count"><?= $n ?></span></button>
                <?php endforeach; ?>
            </div>
            <select class="input input-sm" data-sort="models" aria-label="Urutkan">
                <option value="order">Urutan default</option>
                <option value="price-asc">Harga terendah</option>
                <option value="price-desc">Harga tertinggi</option>
            </select>
        </div>

        <div class="grid-3 catalog-grid" data-tabs-target="models" data-sort-target="models">
            <?php foreach ($models as $m) include ROOT . '/pages/partials/model-card.php'; ?>
        </div>

        <p class="muted small mt">* Harga OTR Balikpapan, dapat berubah sewaktu-waktu. Hubungi kami untuk penawaran terbaik.</p>
    </div>
</section>

<!-- Bar bandingkan (muncul saat ada model yang dicentang) -->
<div class="compare-tray" data-compare-tray hidden>
    <div class="container compare-tray-inner">
        <span><strong data-compare-count>0</strong>/3 dipilih: <span class="muted" data-compare-names></span></span>
        <div class="btn-row">
            <button class="btn btn-ghost btn-sm" data-compare-clear>Hapus</button>
            <a href="#" class="btn btn-primary btn-sm" data-compare-go>Bandingkan</a>
        </div>
    </div>
</div>
