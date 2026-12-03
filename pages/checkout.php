<?php
$shipping = ['reguler' => ['Reguler (3–5 hari)', 25000], 'express' => ['Express (1–2 hari)', 50000], 'ambil' => ['Ambil di dealer', 0]];
$payments = ['transfer' => 'Transfer Bank', 'va' => 'Virtual Account', 'ewallet' => 'E-Wallet', 'cod' => 'Bayar di Dealer'];

$order = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Harga dihitung ulang dari data server, bukan dari browser
    $items = [];
    foreach (json_decode($_POST['cart'] ?? '[]', true) ?: [] as $row) {
        $p = find_by_slug(data('products'), $row['slug'] ?? '');
        $qty = max(1, (int) ($row['qty'] ?? 1));
        if ($p) $items[] = ['name' => $p['name'], 'qty' => $qty, 'total' => $p['price'] * $qty];
    }
    foreach (['nama', 'telepon', 'email', 'alamat'] as $f) {
        if (trim($_POST[$f] ?? '') === '') $errors[] = $f;
    }
    if (!$items) $errors[] = 'keranjang';
    $ship = $shipping[$_POST['kirim'] ?? ''] ?? null;
    $pay  = $payments[$_POST['bayar'] ?? ''] ?? null;
    if (!$ship || !$pay) $errors[] = 'pengiriman';

    if (!$errors) {
        $subtotal = array_sum(array_column($items, 'total'));
        $order = [
            'no' => 'INV-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)),
            'items' => $items, 'subtotal' => $subtotal, 'ship' => $ship, 'pay' => $pay,
            'total' => $subtotal + $ship[1], 'nama' => $_POST['nama'],
        ];
        // TODO tahap 2: simpan ke database & integrasi payment gateway
        $pageScript = '<script>Cart.clear();</script>';
    }
}
?>
<section class="page-head">
    <div class="container">
        <h1><?= $order ? 'Pesanan Diterima' : 'Checkout' ?></h1>
        <?php if (!$order): ?>
            <ol class="steps"><li class="done">Keranjang</li><li class="is-active">Data & Pengiriman</li><li>Selesai</li></ol>
        <?php endif; ?>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
    <?php if ($order): ?>
        <div class="success-box narrow">
            <span class="success-icon"><?= icon('check', 32) ?></span>
            <h2>Terima kasih, <?= e($order['nama']) ?>!</h2>
            <p>Nomor pesanan Anda <strong><?= e($order['no']) ?></strong>. Instruksi pembayaran (<?= e($order['pay']) ?>) akan dikirim ke email Anda.</p>
            <table class="table">
                <?php foreach ($order['items'] as $it): ?>
                    <tr><td><?= e($it['name']) ?> × <?= $it['qty'] ?></td><td class="right"><?= rupiah($it['total']) ?></td></tr>
                <?php endforeach; ?>
                <tr><td><?= e($order['ship'][0]) ?></td><td class="right"><?= rupiah($order['ship'][1]) ?></td></tr>
                <tr><th>Total</th><th class="right"><?= rupiah($order['total']) ?></th></tr>
            </table>
            <a href="<?= url('shop') ?>" class="btn btn-primary mt">Kembali ke Shop</a>
        </div>
    <?php else: ?>
        <?php if ($errors): ?><div class="alert">Mohon lengkapi semua data dan pastikan keranjang tidak kosong.</div><?php endif; ?>
        <form method="post" class="cart-layout" data-checkout>
            <input type="hidden" name="cart" data-cart-input>
            <div class="form-card">
                <h3>Data Pembeli</h3>
                <div class="form-grid">
                    <label class="field"><span>Nama lengkap</span><input class="input" name="nama" required value="<?= e($_POST['nama'] ?? '') ?>"></label>
                    <label class="field"><span>No. telepon</span><input class="input" name="telepon" type="tel" required value="<?= e($_POST['telepon'] ?? '') ?>"></label>
                    <label class="field full"><span>Email</span><input class="input" name="email" type="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
                    <label class="field full"><span>Alamat pengiriman</span><textarea class="input" name="alamat" rows="3" required><?= e($_POST['alamat'] ?? '') ?></textarea></label>
                </div>

                <h3 class="mt">Pengiriman</h3>
                <div class="option-list">
                    <?php $first = true; foreach ($shipping as $k => [$label, $cost]): ?>
                        <label class="option"><input type="radio" name="kirim" value="<?= $k ?>" data-ship="<?= $cost ?>"<?= $first ? ' checked' : '' ?>><span><?= e($label) ?></span><strong><?= $cost ? rupiah($cost) : 'Gratis' ?></strong></label>
                    <?php $first = false; endforeach; ?>
                </div>

                <h3 class="mt">Pembayaran</h3>
                <div class="option-list">
                    <?php $first = true; foreach ($payments as $k => $label): ?>
                        <label class="option"><input type="radio" name="bayar" value="<?= $k ?>"<?= $first ? ' checked' : '' ?>><span><?= e($label) ?></span></label>
                    <?php $first = false; endforeach; ?>
                </div>
            </div>

            <aside class="summary">
                <h3>Pesanan Anda</h3>
                <div data-checkout-items></div>
                <div class="summary-row"><span>Subtotal</span><span data-cart-subtotal>Rp0</span></div>
                <div class="summary-row"><span>Ongkos kirim</span><span data-ship-cost>Rp0</span></div>
                <div class="summary-row total"><span>Total</span><strong data-grand-total>Rp0</strong></div>
                <button class="btn btn-primary btn-block mt">Buat Pesanan</button>
            </aside>
        </form>
    <?php endif; ?>
    </div>
</section>
