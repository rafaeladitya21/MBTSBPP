<?php
$products = data('products');
$p = find_by_slug($products, $slug) ?? not_found();
$title = $p['name'];
$fitNames = array_map(fn($s) => find_by_slug(data('models'), $s)['name'] ?? $s, $p['fits']);
$others = array_slice(array_filter($products, fn($x) => $x['category'] === $p['category'] && $x['slug'] !== $p['slug']), 0, 4);
?>
<section class="section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= url('shop') ?>">Shop</a> / <a href="<?= url('shop?kategori=' . urlencode($p['category'])) ?>"><?= e($p['category']) ?></a> / <span><?= e($p['name']) ?></span>
        </nav>
        <div class="product-detail">
            <div class="product-gallery">
                <?= img('products/' . $p['slug'] . '.jpg', $p['name'], 'ratio-square rounded') ?>
            </div>
            <div class="product-info">
                <small class="muted"><?= e($p['category']) ?></small>
                <h1><?= e($p['name']) ?></h1>
                <p class="price lg"><?= rupiah($p['price']) ?></p>
                <p><?= e($p['desc']) ?></p>
                <dl class="spec-mini">
                    <div><dt>Stok</dt><dd><?= $p['stock'] > 0 ? $p['stock'] . ' tersedia' : 'Habis' ?></dd></div>
                    <div><dt>Cocok untuk</dt><dd><?= $fitNames ? e(implode(', ', $fitNames)) : 'Semua model' ?></dd></div>
                </dl>
                <div class="qty-row">
                    <div class="qty" data-qty>
                        <button type="button" data-step="-1">−</button>
                        <input type="number" value="1" min="1" max="<?= (int) $p['stock'] ?>">
                        <button type="button" data-step="1">+</button>
                    </div>
                    <button class="btn btn-primary" data-add-cart='<?= e(json_encode(['slug' => $p['slug'], 'name' => $p['name'], 'price' => $p['price']])) ?>' data-qty-source>
                        <?= icon('cart', 18) ?> Tambah ke Keranjang
                    </button>
                </div>
                <a href="https://wa.me/<?= e($SITE['whatsapp']) ?>?text=<?= urlencode('Halo, saya tertarik dengan ' . $p['name']) ?>" target="_blank" rel="noopener" class="link-arrow mt">Tanya via WhatsApp <?= icon('arrow', 16) ?></a>
            </div>
        </div>
    </div>
</section>

<?php if ($others): ?>
<section class="section bg-soft">
    <div class="container">
        <h2>Produk Serupa</h2>
        <div class="grid-4">
            <?php foreach ($others as $p) include ROOT . '/pages/partials/product-card.php'; ?>
        </div>
    </div>
</section>
<?php endif; ?>
