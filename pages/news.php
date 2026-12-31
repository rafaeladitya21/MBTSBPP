<?php
/** Daftar berita: berita terbaru tampil besar, sisanya kartu. Ditulis lewat /kelola-berita. */
$news = news_all();
$lead = $news[0] ?? null;
$rest = array_slice($news, 1);
?>
<section class="page-head nw-head">
    <div class="container">
        <span class="eyebrow">Kabar Terbaru</span>
        <h1>Berita</h1>
        <p>Event, kegiatan, serah terima, dan kabar terbaru Mitsubishi Balikpapan bersama Mas <?= e($SITE['sales']['name']) ?>.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <?php if (!$lead): ?>
            <div class="empty">
                <?= icon('newspaper', 40) ?>
                <p>Belum ada berita. Nantikan kabar terbaru dari kami.</p>
            </div>
        <?php else: ?>
            <a href="<?= url('berita/' . $lead['slug']) ?>" class="nw-lead" data-nw-reveal>
                <div class="nw-lead-img">
                    <?php if ($src = news_photo($lead)): ?>
                        <img src="<?= e($src) ?>" alt="<?= e($lead['title']) ?>" fetchpriority="high">
                    <?php else: ?><div class="nw-noimg"><?= icon('newspaper', 48) ?></div><?php endif; ?>
                    <span class="nw-tag-new">Terbaru</span>
                </div>
                <div class="nw-lead-body">
                    <p class="nw-meta">
                        <?php if (!empty($lead['label'])): ?><span class="nw-label"><?= e($lead['label']) ?></span><?php endif; ?>
                        <time datetime="<?= e($lead['date']) ?>"><?= tgl_id($lead['date']) ?></time>
                        <span>· <?= news_minutes($lead) ?> menit baca</span>
                    </p>
                    <h2><?= e($lead['title']) ?></h2>
                    <p class="nw-excerpt"><?= e(news_excerpt($lead, 240)) ?></p>
                    <span class="nw-more">Baca selengkapnya <?= icon('arrow', 16) ?></span>
                </div>
            </a>

            <?php if ($rest): ?>
                <div class="nw-grid">
                    <?php foreach ($rest as $i => $n): ?>
                        <a href="<?= url('berita/' . $n['slug']) ?>" class="nw-card" data-nw-reveal style="--i:<?= $i % 3 ?>">
                            <div class="nw-card-img">
                                <?php if ($src = news_photo($n)): ?>
                                    <img src="<?= e($src) ?>" alt="<?= e($n['title']) ?>" loading="lazy">
                                <?php else: ?><div class="nw-noimg"><?= icon('newspaper', 36) ?></div><?php endif; ?>
                                <?php if (count($n['photos']) > 1): ?><span class="nw-count"><?= icon('images', 14) ?> <?= count($n['photos']) ?></span><?php endif; ?>
                            </div>
                            <p class="nw-meta">
                                <?php if (!empty($n['label'])): ?><span class="nw-label"><?= e($n['label']) ?></span><?php endif; ?>
                                <time datetime="<?= e($n['date']) ?>"><?= tgl_id($n['date']) ?></time>
                            </p>
                            <h3><?= e($n['title']) ?></h3>
                            <p class="nw-excerpt"><?= e(news_excerpt($n, 130)) ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
