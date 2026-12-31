</main>

<?php $waLink = 'https://wa.me/' . $SITE['whatsapp'] . '?text=' . rawurlencode('Halo Mas ' . $SITE['sales']['name'] . ', saya ingin konsultasi mobil Mitsubishi.'); ?>
<footer class="site-footer">
    <canvas class="ft-dots" data-ft-dots aria-hidden="true"></canvas>
    <div class="container">
        <div class="ft-top">
            <div class="ft-brand">
                <a href="<?= url() ?>" class="logo"><?= brand_logo('logo-white') ?></a>
                <p>© <?= date('Y') ?> <?= e($SITE['name']) ?>. Semua hak dilindungi.</p>
            </div>

            <div class="ft-cols">
                <nav class="ft-col" aria-label="Halaman">
                    <h4>Halaman</h4>
                    <a href="<?= url('model') ?>">Semua Model</a>
                    <a href="<?= url('promo') ?>">Promo</a>
                    <a href="<?= url('galeri-customer') ?>">Galeri Customer</a>
                    <a href="<?= url('tentang-kami') ?>">Tentang</a>
                    <a href="<?= url('hubungi-kami') ?>">Hubungi Kami</a>
                </nav>
                <nav class="ft-col" aria-label="Layanan">
                    <h4>Layanan</h4>
                    <a href="<?= url('test-drive') ?>">Test Drive</a>
                    <a href="<?= url('simulasi-kredit') ?>">Simulasi Kredit</a>
                    <a href="<?= url('bandingkan') ?>">Bandingkan Model</a>
                    <a href="<?= url('brosur') ?>">Unduh Brosur</a>
                    <a href="<?= url('cari-dealer') ?>">Cari Dealer</a>
                    <a href="<?= url('berita') ?>">Berita</a>
                </nav>
                <nav class="ft-col" aria-label="Sosial">
                    <h4>Sosial</h4>
                    <?php foreach ($SITE['social'] as $name => $link): ?>
                        <a href="<?= e($link) ?>" target="_blank" rel="noopener"><?= e($name) ?></a>
                    <?php endforeach; ?>
                    <a href="<?= e($waLink) ?>" target="_blank" rel="noopener">WhatsApp</a>
                </nav>
                <?php $intl = '+62 ' . preg_replace('/^0/', '', $SITE['phone']); /* 0813-4769-6529 -> +62 813-4769-6529 */ ?>
                <div class="ft-col ft-contact">
                    <h4>Kontak</h4>
                    <a href="<?= e($waLink) ?>" target="_blank" rel="noopener" class="ft-ct">
                        <small>Telepon &amp; WhatsApp</small>
                        <b><?= e($intl) ?></b>
                    </a>
                    <a href="mailto:<?= e($SITE['email']) ?>" class="ft-ct">
                        <small>Email</small>
                        <b>Kirim email <?= icon('arrow-up-right', 13) ?></b>
                    </a>
                    <span class="ft-ct">
                        <small>Lokasi</small>
                        <b><?= e($SITE['address']) ?></b>
                    </span>
                </div>
            </div>
        </div>

        <div class="ft-word" aria-hidden="true" data-ft-word><?php foreach (mb_str_split('Mitsubishi') as $i => $ch): ?><span style="--i:<?= $i ?>"><?= e($ch) ?></span><?php endforeach; ?></div>
    </div>
</footer>

<!-- Bar aksi cepat (khusus HP) -->
<nav class="m-bar" aria-label="Aksi cepat">
    <a href="tel:<?= e(preg_replace('/\D/', '', $SITE['phone'])) ?>"><?= icon('phone', 20) ?><span>Telepon</span></a>
    <a href="<?= e($waLink) ?>" target="_blank" rel="noopener" class="is-wa"><?= icon('chat', 20) ?><span>WhatsApp</span></a>
    <a href="<?= url('simulasi-kredit') ?>"><?= icon('calc', 20) ?><span>Kredit</span></a>
    <a href="<?= url('test-drive') ?>" class="is-primary"><?= icon('steering-wheel', 20) ?><span>Test Drive</span></a>
</nav>

<a class="wa-float" href="https://wa.me/<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('chat', 24) ?></a>

<script>window.BASE_URL = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= asset('js/main.js') ?>?v=<?= filemtime(ROOT . '/assets/js/main.js') ?>"></script>
<?php if (!empty($pageScript)) echo $pageScript; ?>
</body>
</html>
