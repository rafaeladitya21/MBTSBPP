<?php
/** Satu berita: sampul, isi, galeri foto (lightbox), bagikan, berita lain. */
$n = news_find($slug) ?? not_found();
$title = $n['title'];
$photos = array_map(fn($i) => news_photo($n, $i), array_keys($n['photos']));
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$selfUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . url('berita/' . $n['slug']);
if ($photos) $ogImage = $scheme . '://' . $_SERVER['HTTP_HOST'] . $photos[0];
$shareWa = 'https://wa.me/?text=' . rawurlencode($n['title'] . "\n" . $selfUrl);
$others = array_slice(array_values(array_filter(news_all(), fn($o) => $o['id'] !== $n['id'])), 0, 3);
$gallery = array_slice($photos, 1);
$gCount = count($gallery);
?>
<div class="nw-progress" data-nw-progress aria-hidden="true"></div>

<article class="nw-article">
    <header class="container nw-a-head">
        <a href="<?= url('berita') ?>" class="back-link"><?= icon('left', 16) ?> Semua berita</a>
        <p class="nw-meta">
            <?php if (!empty($n['label'])): ?><span class="nw-label"><?= e($n['label']) ?></span><?php endif; ?>
            <time datetime="<?= e($n['date']) ?>"><?= tgl_id($n['date']) ?></time>
            <span>· <?= news_minutes($n) ?> menit baca</span>
        </p>
        <h1><?= e($n['title']) ?></h1>
        <?php if (trim($n['excerpt'] ?? '') !== ''): ?><p class="nw-lede"><?= e($n['excerpt']) ?></p><?php endif; ?>
        <div class="nw-byline">
            <?= img($SITE['sales']['photo'], $SITE['sales']['name'], 'nw-avatar') ?>
            <span><b><?= e($SITE['sales']['name']) ?></b><small><?= e($SITE['sales']['role']) ?></small></span>
        </div>
    </header>

    <?php if ($photos): ?>
        <figure class="container nw-cover">
            <button type="button" class="nw-cover-btn" data-nw-open="0" aria-label="Perbesar foto sampul">
                <img src="<?= e($photos[0]) ?>" alt="<?= e($n['title']) ?>" fetchpriority="high">
            </button>
        </figure>
    <?php endif; ?>

    <div class="container nw-a-wrap">
        <div class="nw-body">
            <?= news_body_html($n['body']) ?>
        </div>

        <?php if ($gCount): ?>
            <section class="nw-gallery" aria-label="Galeri foto">
                <h2 class="nw-gal-title"><?= icon('images', 20) ?> Galeri <small><?= count($photos) ?> foto</small></h2>
                <div class="nw-mosaic is-<?= min($gCount, 5) ?>">
                    <?php foreach ($gallery as $i => $src): ?>
                        <button type="button" class="nw-tile" data-nw-open="<?= $i + 1 ?>" data-nw-reveal style="--i:<?= $i % 4 ?>" aria-label="Perbesar foto <?= $i + 2 ?>">
                            <img src="<?= e($src) ?>" alt="" loading="lazy">
                        </button>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <div class="nw-share">
            <span>Bagikan</span>
            <a href="<?= e($shareWa) ?>" target="_blank" rel="noopener" class="nw-share-btn"><?= icon('chat', 18) ?> WhatsApp</a>
            <button type="button" class="nw-share-btn" data-nw-copy="<?= e($selfUrl) ?>"><?= icon('link', 18) ?> <span>Salin link</span></button>
        </div>
    </div>
</article>

<section class="section nw-cta-wrap">
    <div class="container">
        <div class="nw-cta">
            <?= img($SITE['sales']['photo'], $SITE['sales']['name'], 'nw-cta-photo') ?>
            <div>
                <h3>Tertarik dengan Mitsubishi?</h3>
                <p>Tanya harga, promo, dan jadwal test drive langsung ke Mas <?= e($SITE['sales']['name']) ?>.</p>
            </div>
            <a href="https://wa.me/<?= e($SITE['whatsapp']) ?>?text=<?= rawurlencode('Halo Mas ' . $SITE['sales']['name'] . ', saya baca berita "' . $n['title'] . '". Boleh tanya-tanya?') ?>" target="_blank" rel="noopener" class="btn btn-primary"><?= icon('chat', 18) ?> Chat WhatsApp</a>
        </div>
    </div>
</section>

<?php if ($others): ?>
<section class="section pt-0">
    <div class="container">
        <div class="section-head">
            <h2>Berita Lainnya</h2>
            <a href="<?= url('berita') ?>" class="link-arrow">Semua berita <?= icon('arrow', 16) ?></a>
        </div>
        <div class="nw-grid">
            <?php foreach ($others as $i => $o): ?>
                <a href="<?= url('berita/' . $o['slug']) ?>" class="nw-card" data-nw-reveal style="--i:<?= $i ?>">
                    <div class="nw-card-img">
                        <?php if ($src = news_photo($o)): ?><img src="<?= e($src) ?>" alt="<?= e($o['title']) ?>" loading="lazy">
                        <?php else: ?><div class="nw-noimg"><?= icon('newspaper', 36) ?></div><?php endif; ?>
                    </div>
                    <p class="nw-meta"><time datetime="<?= e($o['date']) ?>"><?= tgl_id($o['date']) ?></time></p>
                    <h3><?= e($o['title']) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($photos): ?>
<div class="lightbox nw-lightbox" data-nw-lightbox hidden>
    <button class="icon-btn lightbox-close" data-nw-close aria-label="Tutup"><?= icon('close', 24) ?></button>
    <?php if (count($photos) > 1): ?><button class="icon-btn lightbox-nav prev" data-nw-prev aria-label="Sebelumnya"><?= icon('left', 28) ?></button><?php endif; ?>
    <img src="" alt="">
    <span class="nw-lb-count" data-nw-count></span>
    <?php if (count($photos) > 1): ?><button class="icon-btn lightbox-nav next" data-nw-next aria-label="Berikutnya"><?= icon('right', 28) ?></button><?php endif; ?>
</div>
<script>window.NW_PHOTOS = <?= json_encode($photos, JSON_UNESCAPED_SLASHES) ?>;</script>
<?php endif; ?>
