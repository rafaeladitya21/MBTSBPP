<?php
$sent = $_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['nama'] ?? '') !== '';
$topik = $_GET['topik'] ?? '';
$topics = ['Konsultasi Pembelian', 'Pengajuan Kredit', 'Booking Servis', 'Pertanyaan Produk Shop', 'Karir', 'Lainnya'];
if ($topik && !in_array($topik, $topics, true)) array_unshift($topics, $topik);
?>
<section class="page-head">
    <div class="container">
        <h1>Hubungi Kami</h1>
        <p>Tim kami siap membantu Anda.</p>
    </div>
</section>
<section class="section pt-0">
    <div class="container cart-layout">
        <?php if ($sent): ?>
            <div class="success-box">
                <span class="success-icon"><?= icon('check', 32) ?></span>
                <h2>Pesan terkirim</h2>
                <p>Kami akan membalas dalam 1×24 jam kerja.</p>
            </div>
        <?php else: ?>
            <form method="post" class="form-card">
                <div class="form-grid">
                    <label class="field"><span>Nama</span><input class="input" name="nama" required></label>
                    <label class="field"><span>No. telepon</span><input class="input" type="tel" name="telepon" required></label>
                    <label class="field full"><span>Email</span><input class="input" type="email" name="email" required></label>
                    <label class="field full"><span>Topik</span>
                        <select class="input" name="topik"><?php foreach ($topics as $t): ?><option<?= $t === $topik ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select>
                    </label>
                    <label class="field full"><span>Pesan</span><textarea class="input" name="pesan" rows="5" required></textarea></label>
                </div>
                <button class="btn btn-primary mt">Kirim Pesan</button>
            </form>
        <?php endif; ?>
        <aside class="summary">
            <h3>Kontak</h3>
            <p><?= icon('phone', 16) ?> <?= e($SITE['phone']) ?></p>
            <p><?= icon('chat', 16) ?> <a href="https://wa.me/<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener">WhatsApp</a></p>
            <p><?= icon('pin', 16) ?> <?= e($SITE['address']) ?></p>
            <a href="<?= url('cari-dealer') ?>" class="btn btn-outline btn-block mt">Cari Dealer</a>
        </aside>
    </div>
</section>
