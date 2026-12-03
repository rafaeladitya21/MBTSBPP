<section class="model-hero short">
    <?= img('banners/about.jpg', 'Tentang kami', 'hero-img') ?>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="eyebrow">Tentang Kami</span>
        <h1><?= e($SITE['name']) ?></h1>
        <p><?= e($SITE['tagline']) ?></p>
    </div>
</section>
<section class="section">
    <div class="container split">
        <div>
            <h2>Profil Perusahaan</h2>
            <p>Tulis profil singkat perusahaan di sini: sejarah, visi, dan komitmen kepada pelanggan.</p>
        </div>
        <div class="stats">
            <div><strong>25+</strong><span>Tahun pengalaman</span></div>
            <div><strong>50+</strong><span>Dealer resmi</span></div>
            <div><strong>100rb+</strong><span>Pelanggan</span></div>
        </div>
    </div>
</section>
<?php include ROOT . '/pages/partials/sales-card.php'; ?>
<section class="section bg-soft">
    <div class="container grid-3">
        <div class="service-card"><h3>Visi</h3><p>Isi visi perusahaan.</p></div>
        <div class="service-card"><h3>Misi</h3><p>Isi misi perusahaan.</p></div>
        <div class="service-card"><h3>Nilai</h3><p>Isi nilai-nilai perusahaan.</p></div>
    </div>
</section>
