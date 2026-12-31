<?php
// Kiriman form disimpan ke Pesan Masuk di /app, lalu pindah ke ?terkirim=1 (refresh tidak mengirim ulang)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['nama'] ?? '') !== '') {
    if (!form_is_spam()) {
        save_message('kontak', $_POST['nama'], $_POST['telepon'] ?? '', $_POST['email'] ?? '', [
            'Topik' => $_POST['topik'] ?? '', 'Pesan' => $_POST['pesan'] ?? '',
        ]);
    }
    header('Location: ' . url('hubungi-kami') . '?terkirim=1', true, 303);
    exit;
}
$sent = isset($_GET['terkirim']);
$topik = $_GET['topik'] ?? '';
$topics = ['Konsultasi Pembelian', 'Pengajuan Kredit', 'Booking Servis', 'Karir', 'Lainnya'];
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
                <input type="hidden" name="_t" value="<?= time() ?>">
                <label class="hp-field" aria-hidden="true">Website <input name="website" tabindex="-1" autocomplete="off"></label>
                <div class="form-grid">
                    <label class="field"><span>Nama</span><input class="input" name="nama" autocomplete="name" placeholder="Nama lengkap" required></label>
                    <label class="field"><span>No. telepon</span><input class="input" type="tel" name="telepon" autocomplete="tel" placeholder="08xx-xxxx-xxxx" required></label>
                    <label class="field full"><span>Email</span><input class="input" type="email" name="email" autocomplete="email" placeholder="nama@email.com" required></label>
                    <label class="field full"><span>Topik</span>
                        <select class="input" name="topik"><?php foreach ($topics as $t): ?><option<?= $t === $topik ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select>
                    </label>
                    <label class="field full"><span>Pesan</span><textarea class="input" name="pesan" rows="5" placeholder="Tulis pertanyaan Anda, mis. harga & promo Xpander bulan ini" required></textarea></label>
                </div>
                <button class="btn btn-primary mt">Kirim Pesan</button>
            </form>
        <?php endif; ?>
        <aside class="summary">
            <h3>Kontak</h3>
            <div class="summary-sales">
                <strong><?= e($SITE['sales']['name']) ?></strong>
                <span><?= e($SITE['sales']['role']) ?></span>
            </div>
            <p><?= icon('phone', 16) ?> <a href="tel:<?= e(preg_replace('/\D/', '', $SITE['phone'])) ?>"><?= e($SITE['phone']) ?></a></p>
            <p><?= icon('chat', 16) ?> <a href="https://wa.me/<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener">WhatsApp</a></p>
            <p><?= icon('mail', 16) ?> <a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></p>
            <p><?= icon('pin', 16) ?> <?= e($SITE['address']) ?></p>
            <?php foreach ($SITE['social'] as $name => $link): ?>
                <p><?= icon(strtolower($name), 16) ?> <a href="<?= e($link) ?>" target="_blank" rel="noopener"><?= e($name) ?></a></p>
            <?php endforeach; ?>
            <a href="<?= url('cari-dealer') ?>" class="btn btn-outline btn-block mt">Cari Dealer</a>
        </aside>
    </div>
</section>
