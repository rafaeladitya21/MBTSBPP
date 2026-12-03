</main>

<section class="tools-strip">
    <div class="container tools-grid">
        <a href="<?= url('test-drive') ?>"><?= icon('car', 28) ?><span>Test Drive</span></a>
        <a href="<?= url('simulasi-kredit') ?>"><?= icon('calc', 28) ?><span>Simulasi Kredit</span></a>
        <a href="<?= url('brosur') ?>"><?= icon('file', 28) ?><span>Unduh Brosur</span></a>
        <a href="<?= url('cari-dealer') ?>"><?= icon('pin', 28) ?><span>Cari Dealer</span></a>
        <a href="<?= url('hubungi-kami') ?>"><?= icon('chat', 28) ?><span>Konsultasi</span></a>
    </div>
</section>

<footer class="site-footer">
    <div class="container">
        <div class="newsletter">
            <div>
                <a href="<?= url() ?>" class="logo footer-logo"><?= brand_logo('logo-white') ?></a>
                <h3>Dapatkan info terbaru</h3>
                <p>Promo, peluncuran model, dan event langsung ke email Anda.</p>
            </div>
            <form class="newsletter-form" onsubmit="event.preventDefault(); this.innerHTML='<p>Terima kasih, Anda sudah berlangganan.</p>';">
                <input type="text" placeholder="Nama" required>
                <input type="email" placeholder="Email" required>
                <button class="btn btn-primary">Berlangganan</button>
            </form>
        </div>

        <div class="footer-cols">
            <div>
                <h4>Perusahaan</h4>
                <a href="<?= url('tentang-kami') ?>">Tentang Kami</a>
                <a href="<?= url('hubungi-kami') ?>">Karir</a>
            </div>
            <div>
                <h4>Model</h4>
                <?php foreach (data('models') as $m): ?>
                    <a href="<?= url('model/' . $m['slug']) ?>"><?= e($m['name']) ?></a>
                <?php endforeach; ?>
                <a href="<?= url('bandingkan') ?>">Bandingkan Kendaraan</a>
            </div>
            <div>
                <h4>Shopping Tools</h4>
                <a href="<?= url('cari-dealer') ?>">Cari Dealer</a>
                <a href="<?= url('brosur') ?>">Unduh Brosur</a>
                <a href="<?= url('test-drive') ?>">Test Drive</a>
                <a href="<?= url('simulasi-kredit') ?>">Simulasi Kredit</a>
                <a href="<?= url('shop') ?>">Shop Online</a>
            </div>
            <div>
                <h4>Bantuan</h4>
                <a href="<?= url('hubungi-kami') ?>">Hubungi Kami</a>
                <a href="tel:<?= e($SITE['phone']) ?>"><?= e($SITE['phone']) ?></a>
                <a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a>
                <div class="social">
                    <?php foreach ($SITE['social'] as $name => $link): ?>
                        <a href="<?= e($link) ?>"><?= e($name) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© <?= date('Y') ?> <?= e($SITE['name']) ?>. Semua hak dilindungi.</span>
            <span><a href="#">Kebijakan Privasi</a><a href="#">Syarat & Ketentuan</a></span>
        </div>
    </div>
</footer>

<a class="wa-float" href="https://wa.me/<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('chat', 24) ?></a>

<script>window.BASE_URL = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= asset('js/main.js') ?>"></script>
<?php if (!empty($pageScript)) echo $pageScript; ?>
</body>
</html>
