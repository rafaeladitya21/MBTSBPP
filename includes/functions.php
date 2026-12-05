<?php
/** Helper umum */

function e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

function asset(string $path): string
{
    return BASE_URL . 'assets/' . ltrim($path, '/');
}

function rupiah(int|float $n): string
{
    return 'Rp' . number_format($n, 0, ',', '.');
}

/**
 * Tampilkan gambar dari assets/img/{path}.
 * Jika file belum ada, tampil placeholder berisi path yang harus diisi,
 * jadi tim tinggal menaruh file dengan nama yang sama.
 */
function img(string $path, string $alt = '', string $class = ''): string
{
    $file = ROOT . '/assets/img/' . ltrim($path, '/');
    if (is_file($file)) {
        return '<img src="' . e(asset('img/' . $path)) . '" alt="' . e($alt) . '" class="' . e($class) . '" loading="lazy">';
    }
    return '<div class="ph ' . e($class) . '" role="img" aria-label="' . e($alt) . '"><span>' . e('assets/img/' . $path) . '</span></div>';
}

/**
 * Gambar banner (hero) HD: banner lebar untuk laptop/PC, dan banner POTRET untuk HP bila ada
 * ({nama}-m.webp di folder yang sama, mis. models/xpander/hero-m.webp).
 * $first = banner pertama yang langsung terlihat: dimuat segera (tidak lazy) agar halaman cepat tampil.
 */
function hero_img(string $path, string $alt = '', string $class = 'hero-img', bool $first = false): string
{
    if (!is_file(ROOT . '/assets/img/' . $path)) return img($path, $alt, $class);
    $mobile = preg_replace('/\.\w+$/', '-m.webp', $path);
    $hasM = is_file(ROOT . '/assets/img/' . $mobile);
    // banner potret resmi yang sudah memuat tulisan nama model → logo kita disembunyikan di HP agar tidak dobel
    $titled = $hasM && in_array($mobile, ['models/destinator/hero-m.webp', 'models/triton/hero-m.webp'], true);
    $load = $first ? 'fetchpriority="high"' : 'loading="lazy"';
    return '<picture class="' . e($class) . '-pic' . ($hasM ? ' has-m' : '') . ($titled ? ' is-titled' : '') . '">'
        . ($hasM ? '<source media="(max-width: 700px)" srcset="' . e(asset('img/' . $mobile)) . '">' : '')
        . '<img src="' . e(asset('img/' . $path)) . '" alt="' . e($alt) . '" class="' . e($class) . '" ' . $load . ' decoding="async">'
        . '</picture>';
}

/**
 * Cari file brand di assets/img/brand/ dengan ekstensi apa saja yang didukung.
 * Contoh: brand_file('logo') -> 'img/brand/logo.svg' atau null bila belum ada.
 */
function brand_file(string $name, array $ext = ['svg', 'png', 'webp', 'jpg']): ?string
{
    foreach ($ext as $x) {
        if (is_file(ROOT . "/assets/img/brand/$name.$x")) return "img/brand/$name.$x";
    }
    return null;
}

/** Logo: pakai file jika ada, kalau belum tampil logo teks sementara */
function brand_logo(string $variant = 'logo'): string
{
    global $SITE;
    $file = brand_file($variant) ?? brand_file('logo');
    if ($file) {
        $text = !empty($SITE['logo_text']) ? '<span class="logo-text">' . e($SITE['logo_text']) . '</span>' : '';
        return '<img src="' . e(asset($file)) . '" alt="' . e($SITE['name']) . '">' . $text;
    }
    return '<span class="logo-mark"></span><span>' . e($SITE['name']) . '</span>';
}

/**
 * Ikon Lucide (https://lucide.dev), dirender inline dari assets/icons/lucide/{nama}.svg.
 * Pakai nama ikon Lucide apa saja, mis. icon('fuel'), icon('gauge', 24).
 * Nama lama (cart, pin, chat, ...) tetap didukung lewat alias di bawah.
 */
function icon(string $name, int $size = 20, float $stroke = 1.7): string
{
    static $cache = [];
    $alias = [
        'cart'    => 'shopping-cart',
        'close'   => 'x',
        'chevron' => 'chevron-down',
        'arrow'   => 'arrow-right',
        'left'    => 'chevron-left',
        'right'   => 'chevron-right',
        'pin'     => 'map-pin',
        'file'    => 'file-text',
        'calc'    => 'calculator',
        'chat'    => 'message-circle',
        'box'     => 'package',
        'brush'   => 'paintbrush',
        'trash'   => 'trash-2',
    ];
    $name = $alias[$name] ?? $name;

    if (!isset($cache[$name])) {
        $inner = '';
        if (preg_match('/^[a-z0-9-]+$/', $name)) {
            $file = ROOT . '/assets/icons/lucide/' . $name . '.svg';
            if (is_file($file) && preg_match('#<svg[^>]*>(.*)</svg>#s', file_get_contents($file), $m)) {
                $inner = preg_replace('/\s*\n\s*/', '', $m[1]);
            }
        }
        $cache[$name] = $inner;
    }

    return '<svg class="icon lucide lucide-' . $name . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $stroke . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $cache[$name] . '</svg>';
}

/** Pesan teks untuk memesan produk via WhatsApp ({qty} diisi JS bila ada pilihan jumlah) */
function wa_order_text(string $product, bool $withQty = false): string
{
    global $SITE;
    return 'Halo Mas ' . $SITE['sales']['name'] . ', saya mau pesan ' . $product . ($withQty ? '{qty}' : '') . '. Apakah stoknya tersedia?';
}

/** Link wa.me lengkap dengan pesan pemesanan produk */
function wa_order_link(string $product): string
{
    global $SITE;
    return 'https://wa.me/' . $SITE['whatsapp'] . '?text=' . rawurlencode(wa_order_text($product));
}

/** "Quartz White Pearl" -> "quartz-white-pearl" */
function slugify(string $s): string
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');
}

function active(string $route, string $current): string
{
    return $route === $current ? ' is-active' : '';
}

/** Ambil data dari folder /data */
function data(string $name): array
{
    static $cache = [];
    return $cache[$name] ??= require ROOT . '/data/' . $name . '.php';
}

function find_by_slug(array $items, ?string $slug): ?array
{
    foreach ($items as $item) {
        if ($item['slug'] === $slug) return $item;
    }
    return null;
}

function not_found(): never
{
    global $SITE, $route;
    while (ob_get_level()) ob_end_clean();
    http_response_code(404);
    $title = 'Halaman tidak ditemukan';
    require ROOT . '/includes/header.php';
    require ROOT . '/pages/404.php';
    require ROOT . '/includes/footer.php';
    exit;
}
