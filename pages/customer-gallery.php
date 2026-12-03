<?php
/**
 * Galeri Customer — foto serah terima kendaraan.
 * Cukup taruh foto (jpg / png / webp) di assets/img/galeri-customer/, otomatis tampil.
 * - Foto kembar (isi file sama) otomatis hanya tampil sekali.
 * - Keterangan diambil dari nama file, mis. "2026-12-03-pak-budi-xpander.jpg" -> "Pak Budi Xpander".
 *   Nama bawaan kamera / WhatsApp ("WhatsApp Image ...", "IMG_...") tidak ditampilkan sebagai keterangan.
 */
$dir = 'galeri-customer/';
$files = glob(ROOT . '/assets/img/' . $dir . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a) ?: strnatcasecmp(basename($b), basename($a)));

$photos = []; $seen = [];
foreach ($files as $f) {
    $hash = md5_file($f);
    if (isset($seen[$hash])) continue;
    $seen[$hash] = true;
    $name = pathinfo($f, PATHINFO_FILENAME);
    $auto = preg_match('/^(whatsapp|img|dsc|pxl|photo|foto|image|screenshot|\d+$)/i', $name);
    $name = preg_replace('/^\d{4}-\d{2}-\d{2}[-_ ]*/', '', $name);
    $photos[] = [
        'src' => asset('img/' . $dir . rawurlencode(basename($f))),
        'cap' => $auto ? '' : ucwords(trim(preg_replace('/[-_]+/', ' ', $name))),
    ];
}
$n = count($photos);
$wa = 'https://wa.me/' . $SITE['whatsapp'] . '?text=' . rawurlencode('Halo, saya ingin konsultasi pembelian mobil Mitsubishi.');

// Dinding foto: 2 baris, baris kedua urutan dibalik & digeser agar tidak terlihat sama
$row1 = $photos;
$row2 = array_reverse($photos);
if ($n > 3) $row2 = array_merge(array_slice($row2, (int) ($n / 2)), array_slice($row2, 0, (int) ($n / 2)));
?>

<section class="cg-hero">
    <div class="cg-backdrop" aria-hidden="true">
        <?php foreach ($photos as $i => $p): ?>
            <div class="cg-backdrop-img<?= $i ? '' : ' is-active' ?>" style="background-image:url('<?= e($p['src']) ?>')"></div>
        <?php endforeach; ?>
    </div>

    <div class="container cg-head">
        <span class="eyebrow">Momen Bahagia</span>
        <h1>Galeri Customer</h1>
        <p>Terima kasih telah mempercayakan perjalanan Anda bersama kami. Inilah momen serah terima bersama keluarga besar customer kami.</p>
    </div>

    <?php if ($photos): ?>
        <div class="cg-carousel" data-cust-carousel tabindex="0" aria-roledescription="carousel" aria-label="Foto customer">
            <div class="cg-stage">
                <?php foreach ($photos as $i => $p): ?>
                    <figure class="cg-slide" data-index="<?= $i ?>" aria-label="Foto <?= $i + 1 ?> dari <?= $n ?>">
                        <img src="<?= e($p['src']) ?>" alt="<?= e($p['cap'] ?: 'Customer ' . $SITE['name'] . ' ' . ($i + 1)) ?>" <?= $i > 3 && $i < $n - 2 ? 'loading="lazy"' : '' ?> draggable="false">
                        <?php if ($p['cap']): ?><figcaption><?= e($p['cap']) ?></figcaption><?php endif; ?>
                        <span class="cg-zoom"><?= icon('maximize-2', 18) ?></span>
                    </figure>
                <?php endforeach; ?>
            </div>

            <div class="container cg-controls">
                <span class="cg-count"><strong data-cg-current>01</strong> / <?= str_pad((string) $n, 2, '0', STR_PAD_LEFT) ?></span>
                <div class="cg-nav">
                    <button type="button" class="cg-btn" data-cg-prev aria-label="Sebelumnya"><?= icon('left', 22) ?></button>
                    <button type="button" class="cg-btn" data-cg-next aria-label="Berikutnya"><?= icon('right', 22) ?></button>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="container">
            <div class="empty cg-empty">
                <?= icon('camera', 40) ?>
                <p>Foto customer akan segera hadir.</p>
                <small>Taruh foto di <code>assets/img/galeri-customer/</code>, otomatis tampil di sini.</small>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php if ($n > 1): ?>
<section class="section cg-wall-section">
    <div class="container section-head">
        <div>
            <h2>Setiap Kunci, Sebuah Cerita</h2>
            <p><?= $n ?> momen serah terima — dan terus bertambah.</p>
        </div>
    </div>
    <div class="cg-wall">
        <?php foreach ([$row1, $row2] as $r => $row): ?>
            <div class="cg-row<?= $r ? ' is-reverse' : '' ?>" style="--dur: <?= max(30, count($row) * 6) ?>s">
                <div class="cg-track">
                    <?php for ($copy = 0; $copy < 2; $copy++): foreach ($row as $p): $idx = array_search($p, $photos, true); ?>
                        <button type="button" class="cg-tile" data-cg-open="<?= $idx ?>"<?= $copy ? ' aria-hidden="true" tabindex="-1"' : '' ?> aria-label="Lihat foto <?= $idx + 1 ?>">
                            <img src="<?= e($p['src']) ?>" alt="" loading="lazy" draggable="false">
                        </button>
                    <?php endforeach; endfor; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="section cg-cta">
    <div class="container cg-cta-inner">
        <div>
            <h2>Jadilah Bagian dari Keluarga Kami</h2>
            <p>Wujudkan Mitsubishi impian Anda. Tim kami siap membantu dari test drive hingga serah terima.</p>
        </div>
        <div class="btn-row">
            <a href="<?= url('test-drive') ?>" class="btn btn-primary">Jadwalkan Test Drive</a>
            <a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-light"><?= icon('chat', 18) ?> Chat WhatsApp</a>
        </div>
    </div>
</section>

<div class="lightbox" data-cg-lightbox hidden>
    <button class="icon-btn lightbox-close" data-cg-close aria-label="Tutup"><?= icon('close', 24) ?></button>
    <button class="icon-btn lightbox-nav prev" data-cg-lb-prev aria-label="Sebelumnya"><?= icon('left', 28) ?></button>
    <img src="" alt="">
    <span class="cg-lb-count" data-cg-lb-count></span>
    <button class="icon-btn lightbox-nav next" data-cg-lb-next aria-label="Berikutnya"><?= icon('right', 28) ?></button>
</div>
