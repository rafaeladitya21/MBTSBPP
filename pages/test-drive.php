<?php
$models = data('models');
$dealers = data('content')['dealers'];
$sent = $_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['nama'] ?? '') !== '';
$selected = $_GET['model'] ?? '';
?>
<section class="page-head">
    <div class="container">
        <h1>Test Drive</h1>
        <p>Rasakan langsung pengalaman berkendara. Pilih model, dealer, dan jadwal Anda.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container narrow">
        <?php if ($sent): ?>
            <div class="success-box">
                <span class="success-icon"><?= icon('check', 32) ?></span>
                <h2>Permintaan terkirim</h2>
                <p>Tim dealer akan menghubungi Anda untuk konfirmasi jadwal test drive.</p>
                <a href="<?= url() ?>" class="btn btn-primary mt">Kembali ke Beranda</a>
            </div>
        <?php else: ?>
            <form method="post" class="form-card">
                <h3>1. Pilih Model</h3>
                <div class="model-radio">
                    <?php foreach ($models as $i => $m): ?>
                        <label>
                            <input type="radio" name="model" value="<?= e($m['slug']) ?>"<?= ($selected ? $selected === $m['slug'] : $i === 0) ? ' checked' : '' ?>>
                            <span><?= img('models/' . $m['slug'] . '/thumb.webp', $m['name'], 'ratio-wide') ?><?= e($m['name']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <h3 class="mt">2. Dealer & Jadwal</h3>
                <div class="form-grid">
                    <label class="field full"><span>Dealer</span>
                        <select class="input" name="dealer" required>
                            <?php foreach ($dealers as $d): ?><option><?= e($d['name']) ?></option><?php endforeach; ?>
                        </select>
                    </label>
                    <label class="field"><span>Tanggal</span><input class="input" type="date" name="tanggal" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required></label>
                    <label class="field"><span>Waktu</span>
                        <select class="input" name="waktu"><option>09:00 – 12:00</option><option>13:00 – 16:00</option><option>16:00 – 18:00</option></select>
                    </label>
                </div>

                <h3 class="mt">3. Data Diri</h3>
                <div class="form-grid">
                    <label class="field"><span>Nama lengkap</span><input class="input" name="nama" required></label>
                    <label class="field"><span>No. telepon</span><input class="input" type="tel" name="telepon" required></label>
                    <label class="field full"><span>Email</span><input class="input" type="email" name="email" required></label>
                    <label class="check full"><input type="checkbox" required> Saya setuju data saya digunakan untuk keperluan test drive.</label>
                </div>
                <button class="btn btn-primary mt">Kirim Permintaan</button>
            </form>
        <?php endif; ?>
    </div>
</section>
