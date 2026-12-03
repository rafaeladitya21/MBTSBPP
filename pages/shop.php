<?php
$products = data('products');
$models = data('models');
$cats = array_values(array_unique(array_column($products, 'category')));

$q     = trim($_GET['q'] ?? '');
$cat   = $_GET['kategori'] ?? '';
$model = $_GET['model'] ?? '';
$sort  = $_GET['urut'] ?? '';

$list = array_filter($products, function ($p) use ($q, $cat, $model) {
    if ($q !== '' && stripos($p['name'], $q) === false) return false;
    if ($cat !== '' && $p['category'] !== $cat) return false;
    if ($model !== '' && $p['fits'] && !in_array($model, $p['fits'], true)) return false;
    return true;
});
if ($sort === 'murah') usort($list, fn($a, $b) => $a['price'] <=> $b['price']);
if ($sort === 'mahal') usort($list, fn($a, $b) => $b['price'] <=> $a['price']);
?>
<section class="page-head">
    <div class="container">
        <h1>Shop</h1>
        <p>Aksesoris, suku cadang asli, dan merchandise resmi.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container shop-layout">
        <form class="shop-filter" method="get">
            <label class="field">
                <span>Cari produk</span>
                <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Nama produk…">
            </label>
            <label class="field">
                <span>Kategori</span>
                <select class="input" name="kategori">
                    <option value="">Semua kategori</option>
                    <?php foreach ($cats as $c): ?>
                        <option<?= $c === $cat ? ' selected' : '' ?>><?= e($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Cocok untuk model</span>
                <select class="input" name="model">
                    <option value="">Semua model</option>
                    <?php foreach ($models as $m): ?>
                        <option value="<?= e($m['slug']) ?>"<?= $m['slug'] === $model ? ' selected' : '' ?>><?= e($m['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Urutkan</span>
                <select class="input" name="urut">
                    <option value="">Terbaru</option>
                    <option value="murah"<?= $sort === 'murah' ? ' selected' : '' ?>>Harga terendah</option>
                    <option value="mahal"<?= $sort === 'mahal' ? ' selected' : '' ?>>Harga tertinggi</option>
                </select>
            </label>
            <button class="btn btn-primary btn-block">Terapkan</button>
            <a href="<?= url('shop') ?>" class="btn btn-ghost btn-block">Reset</a>
        </form>

        <div>
            <p class="muted mb"><?= count($list) ?> produk</p>
            <?php if ($list): ?>
                <div class="grid-3">
                    <?php foreach ($list as $p) include ROOT . '/pages/partials/product-card.php'; ?>
                </div>
            <?php else: ?>
                <div class="empty">Produk tidak ditemukan. Coba ubah filter.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
