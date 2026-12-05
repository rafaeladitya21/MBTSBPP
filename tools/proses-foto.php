<?php
/**
 * Proses foto mobil: assets/img/_mentah/{slug}/  ->  assets/img/models/{slug}/
 *
 * Jalankan: klik dua kali proses-foto.bat (di folder utama), atau
 *           php -d extension=gd tools/proses-foto.php [slug]
 *
 * Nama file mentah (ekstensi bebas: jpg / jpeg / png / webp):
 *   thumb.*        -> thumb.webp     1200x675  dipotong rapat, latar transparan dipertahankan
 *   hero.*         -> hero.jpg       2560x1200 crop tengah (banner lebar, layar laptop/PC)
 *   hero-m.*       -> hero-m.webp    lebar maks 1080, rasio asli (banner POTRET khusus HP, tidak dipotong)
 *   fitur-1.* ...  -> fitur-1.jpg    1200x900  crop tengah (urutan = urutan 'highlights')
 *   file lain      -> gallery-1.jpg  1600x900  crop tengah, diberi nomor urut sesuai nama file
 *
 * Foto per WARNA (konfigurator) taruh di subfolder warna/, nama file = key warna:
 *   warna/{warna}.*            -> warna/{warna}.webp           1600x900 dipotong rapat
 *   warna/{varian}/{warna}.*   -> warna/{varian}/{warna}.webp  (opsional, khusus varian tertentu)
 *   Key = nama huruf kecil, spasi jadi "-", mis. "Quartz White Pearl" -> quartz-white-pearl
 */

if (!extension_loaded('gd')) {
    exit("GD belum aktif. Jalankan lewat proses-foto.bat atau: php -d extension=gd tools/proses-foto.php\n");
}

$root   = dirname(__DIR__);
$rawDir = "$root/assets/img/_mentah";
$outDir = "$root/assets/img/models";
$only   = $argv[1] ?? null;

$rules = [
    'thumb' => ['webp', 1200, 675, 'contain'],
    'hero'  => ['jpg', 2560, 1200, 'cover'],
    'hero-m'=> ['webp', 1080, 0, 'fit'],
    'warna' => ['png', 1200, 675, 'contain'],
    'fitur' => ['jpg', 1200, 900, 'cover'],
    'galeri'=> ['jpg', 1600, 900, 'cover'],
];

$total = 0;
foreach (glob("$rawDir/*", GLOB_ONLYDIR) as $dir) {
    $slug = basename($dir);
    if ($only && $slug !== $only) continue;

    $files = array_values(array_filter(glob("$dir/*"), fn($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f)));
    $colorFiles = array_filter(array_merge(glob("$dir/warna/*") ?: [], glob("$dir/warna/*/*") ?: []), fn($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f));
    if (!$files && !$colorFiles) continue;
    natcasesort($files);

    echo "\n[$slug]\n";
    @mkdir("$outDir/$slug", 0777, true);

    // Foto warna (konfigurator)
    foreach ($colorFiles as $file) {
        $rel = substr(dirname($file), strlen("$dir/"));            // "warna" atau "warna/{varian}"
        $rel = implode('/', array_map('slugify', explode('/', str_replace('\\', '/', $rel))));
        $key = slugify(pathinfo($file, PATHINFO_FILENAME));
        $src = load($file);
        if (!$src) { echo "  ! gagal dibaca: " . basename($file) . "\n"; continue; }
        @mkdir("$outDir/$slug/$rel", 0777, true);
        $target = "$outDir/$slug/$rel/$key.webp";
        imagewebp(contain(trim_image($src), 1600, 900), $target, 86);
        printf("  %-28s -> %-36s %4d KB\n", "$rel/" . basename($file), "$rel/$key.webp", filesize($target) / 1024);
        $total++;
    }

    $galleryNo = 0;

    foreach ($files as $file) {
        $base = strtolower(pathinfo($file, PATHINFO_FILENAME));

        if ($base === 'thumb')                                  { $type = 'thumb'; $name = 'thumb'; }
        elseif ($base === 'hero')                               { $type = 'hero';  $name = 'hero'; }
        elseif ($base === 'hero-m')                             { $type = 'hero-m'; $name = 'hero-m'; }
        elseif (preg_match('/^fitur-?(\d+)$/', $base, $x))     { $type = 'fitur'; $name = 'fitur-' . (int) $x[1]; }
        else                                                    { $type = 'galeri'; $name = 'gallery-' . (++$galleryNo); }

        [$ext, $w, $h, $mode] = $rules[$type];
        $src = load($file);
        if (!$src) { echo "  ! gagal dibaca: " . basename($file) . "\n"; continue; }

        $out = match ($mode) { 'contain' => contain(trim_image($src), $w, $h), 'fit' => fit($src, $w), default => cover($src, $w, $h) };
        $target = "$outDir/$slug/$name.$ext";
        match ($ext) { 'png' => imagepng($out, $target, 9), 'webp' => imagewebp($out, $target, 86), default => imagejpeg($out, $target, 82) };

        printf("  %-28s -> %-16s %4d KB\n", basename($file), "$name.$ext", filesize($target) / 1024);
        $total++;
    }

    // hapus sisa gallery lama yang nomornya lebih besar
    foreach (glob("$outDir/$slug/gallery-*.jpg") as $old) {
        if ((int) preg_replace('/\D/', '', basename($old)) > $galleryNo) unlink($old);
    }
}
echo $total ? "\nSelesai: $total foto diproses.\n" : "\nTidak ada foto. Taruh foto di assets/img/_mentah/{nama-model}/\n";

/* ---------------------------------------------------------------- */

function slugify(string $s): string
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');
}

function load(string $f): GdImage|false
{
    $img = match (strtolower(pathinfo($f, PATHINFO_EXTENSION))) {
        'png'  => @imagecreatefrompng($f),
        'webp' => @imagecreatefromwebp($f),
        default => @imagecreatefromjpeg($f),
    };
    if ($img && !imageistruecolor($img)) imagepalettetotruecolor($img);
    return $img;
}

function canvas(int $w, int $h, bool $transparent): GdImage
{
    $c = imagecreatetruecolor($w, $h);
    imagealphablending($c, false);
    imagesavealpha($c, true);
    imagefill($c, 0, 0, $transparent ? imagecolorallocatealpha($c, 0, 0, 0, 127) : imagecolorallocate($c, 255, 255, 255));
    imagealphablending($c, true);
    return $c;
}

/** Potong area kosong (transparan / putih) di sekeliling objek */
function trim_image(GdImage $im): GdImage
{
    $w = imagesx($im); $h = imagesy($im);
    $step = max(1, (int) floor(max($w, $h) / 1500));
    $minX = $w; $minY = $h; $maxX = 0; $maxY = 0;
    for ($y = 0; $y < $h; $y += $step) {
        for ($x = 0; $x < $w; $x += $step) {
            $c = imagecolorat($im, $x, $y);
            $a = ($c >> 24) & 127; $r = ($c >> 16) & 255; $g = ($c >> 8) & 255; $b = $c & 255;
            if ($a < 110 && !($r > 245 && $g > 245 && $b > 245)) {
                if ($x < $minX) $minX = $x; if ($x > $maxX) $maxX = $x;
                if ($y < $minY) $minY = $y; if ($y > $maxY) $maxY = $y;
            }
        }
    }
    if ($maxX <= $minX || $maxY <= $minY) return $im;
    $cw = $maxX - $minX + 1; $ch = $maxY - $minY + 1;
    $out = canvas($cw, $ch, true);
    imagealphablending($out, false);
    imagecopy($out, $im, 0, 0, $minX, $minY, $cw, $ch);
    return $out;
}

/** Muat utuh di dalam kotak w x h, latar transparan, objek di tengah-bawah */
function contain(GdImage $im, int $w, int $h): GdImage
{
    $pad = 0.04;
    $sw = imagesx($im); $sh = imagesy($im);
    $s = min($w * (1 - 2 * $pad) / $sw, $h * (1 - 2 * $pad) / $sh);
    if ($s > 1) {               // foto lebih kecil dari target: jangan diperbesar (biar tidak buram),
        $w = (int) round($w / $s); // kanvas yang diperkecil, rasio tetap sama
        $h = (int) round($h / $s);
        $s = 1;
    }
    $nw = (int) round($sw * $s); $nh = (int) round($sh * $s);
    $out = canvas($w, $h, true);
    imagealphablending($out, false);
    imagecopyresampled($out, $im, (int) (($w - $nw) / 2), (int) ($h - $nh - $h * $pad), 0, 0, $nw, $nh, $sw, $sh);
    return $out;
}

/** Perkecil ke lebar maks w (rasio asli, tanpa dipotong, tidak pernah diperbesar) */
function fit(GdImage $im, int $w): GdImage
{
    $sw = imagesx($im); $sh = imagesy($im);
    if ($sw <= $w) return $im;
    $h = (int) round($sh * $w / $sw);
    $out = canvas($w, $h, false);
    imagecopyresampled($out, $im, 0, 0, 0, 0, $w, $h, $sw, $sh);
    return $out;
}

/** Isi penuh kotak w x h, kelebihan dipotong dari tengah */
function cover(GdImage $im, int $w, int $h): GdImage
{
    $sw = imagesx($im); $sh = imagesy($im);
    $s = max($w / $sw, $h / $sh);
    $cw = (int) round($w / $s); $ch = (int) round($h / $s);
    $out = canvas($w, $h, false);
    imagecopyresampled($out, $im, 0, 0, (int) (($sw - $cw) / 2), (int) (($sh - $ch) / 2), $w, $h, $cw, $ch);
    return $out;
}
