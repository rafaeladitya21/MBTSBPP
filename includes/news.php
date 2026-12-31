<?php
/**
 * Berita: data disimpan di data/berita.json, foto di assets/img/berita/{id}/.
 * Ditulis lewat halaman /kelola-berita (butuh password admin di config/config.php).
 */

const NEWS_FILE = ROOT . '/data/berita.json';
const NEWS_IMG  = 'berita';               // relatif ke assets/img/

/** Semua berita, terbaru dulu (tanggal, lalu waktu dibuat). */
function news_all(): array
{
    if (!is_file(NEWS_FILE)) return [];
    $list = json_decode((string) file_get_contents(NEWS_FILE), true);
    if (!is_array($list)) return [];
    usort($list, fn($a, $b) => [$b['date'], $b['created']] <=> [$a['date'], $a['created']]);
    return $list;
}

function news_find(?string $slug): ?array
{
    foreach (news_all() as $n) if ($n['slug'] === $slug) return $n;
    return null;
}

function news_find_id(?string $id): ?array
{
    foreach (news_all() as $n) if ($n['id'] === $id) return $n;
    return null;
}

/** Simpan seluruh daftar (ditulis ke file sementara lalu di-rename agar tidak pernah setengah jadi). */
function news_write(array $list): void
{
    $tmp = NEWS_FILE . '.tmp';
    file_put_contents($tmp, json_encode(array_values($list), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    rename($tmp, NEWS_FILE);
}

/** Slug unik dari judul. */
function news_slug(string $title, string $exceptId = ''): string
{
    $base = slugify(strip_tags($title)) ?: 'berita';
    $base = substr($base, 0, 80);
    $taken = array_column(array_filter(news_all(), fn($n) => $n['id'] !== $exceptId), 'slug');
    $slug = $base;
    for ($i = 2; in_array($slug, $taken, true); $i++) $slug = $base . '-' . $i;
    return $slug;
}

/** URL foto berita. */
function news_photo(array $n, int $i = 0): ?string
{
    $f = $n['photos'][$i] ?? null;
    return $f ? asset('img/' . NEWS_IMG . '/' . $n['id'] . '/' . $f) : null;
}

/** "2026-12-07" -> "7 Desember 2026" */
function tgl_id(string $ymd, bool $short = false): string
{
    $bln = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($ymd) ?: time();
    $m = $bln[(int) date('n', $t)];
    return date('j', $t) . ' ' . ($short ? substr($m, 0, 3) : $m) . ' ' . date('Y', $t);
}

/** Ringkasan: isi kolom ringkasan, atau potongan awal isi berita. */
function news_excerpt(array $n, int $len = 170): string
{
    if (trim($n['excerpt'] ?? '') !== '') return trim($n['excerpt']);
    $plain = trim(preg_replace('/\s+/', ' ', preg_replace('/^(##|>|-)\s*/m', '', $n['body'])));
    return mb_strlen($plain) > $len ? rtrim(mb_substr($plain, 0, $len)) . '…' : $plain;
}

/**
 * Foto Galeri Customer (assets/img/galeri-customer/), terbaru dulu.
 * Tiap item: file, src, cap (keterangan dari nama file), dup (true = kembar dengan foto lain, tidak ditampilkan).
 *   "2026-12-03-pak-budi-xpander.jpg" / "pak-budi-xpander__a1b2c3.webp" -> "Pak Budi Xpander"
 *   Nama bawaan kamera / WhatsApp / "foto__..." -> tanpa keterangan.
 */
function gallery_photos(): array
{
    $dir = ROOT . '/assets/img/galeri-customer/';
    $files = glob($dir . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
    usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a) ?: strnatcasecmp(basename($b), basename($a)));
    $out = []; $seen = [];
    foreach ($files as $f) {
        $hash = md5_file($f);
        $name = preg_replace('/__[a-f0-9]{4,}$/', '', pathinfo($f, PATHINFO_FILENAME));
        $auto = preg_match('/^(whatsapp|img|dsc|pxl|photo|foto|image|screenshot|\d+$)/i', $name);
        $name = preg_replace('/^\d{4}-\d{2}-\d{2}[-_ ]*/', '', $name);
        $out[] = [
            'file' => basename($f),
            'src'  => asset('img/galeri-customer/' . rawurlencode(basename($f))),
            'cap'  => $auto ? '' : ucwords(trim(preg_replace('/[-_]+/', ' ', $name))),
            'dup'  => isset($seen[$hash]),
        ];
        $seen[$hash] = true;
    }
    return $out;
}

function news_minutes(array $n): int
{
    return max(1, (int) round(str_word_count(strip_tags($n['body'])) / 200));
}

/**
 * Isi berita -> HTML aman.
 *   baris kosong   = paragraf baru
 *   "## Judul"     = sub-judul
 *   "> kutipan"    = kutipan besar
 *   "- poin"       = daftar poin
 */
function news_body_html(string $body): string
{
    $out = '';
    foreach (preg_split('/\R{2,}/', trim(str_replace("\r", '', $body))) as $block) {
        $block = trim($block);
        if ($block === '') continue;
        if (str_starts_with($block, '## ')) {
            $out .= '<h2>' . e(substr($block, 3)) . '</h2>';
        } elseif (str_starts_with($block, '>')) {
            $out .= '<blockquote>' . nl2br(e(trim(preg_replace('/^>\s?/m', '', $block)))) . '</blockquote>';
        } elseif (preg_match('/^- /', $block)) {
            $items = array_map(fn($l) => '<li>' . e(trim(preg_replace('/^-\s*/', '', $l))) . '</li>', preg_split('/\n/', $block));
            $out .= '<ul>' . implode('', $items) . '</ul>';
        } else {
            $out .= '<p>' . nl2br(e($block)) . '</p>';
        }
    }
    return $out;
}
