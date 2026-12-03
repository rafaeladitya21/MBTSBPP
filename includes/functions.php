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

/** Ikon SVG garis sederhana */
function icon(string $name, int $size = 20): string
{
    $paths = [
        'cart'    => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h12L22 7H6.2"/>',
        'menu'    => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'close'   => '<path d="M6 6l12 12M18 6L6 18"/>',
        'chevron' => '<path d="M6 9l6 6 6-6"/>',
        'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'left'    => '<path d="M15 6l-6 6 6 6"/>',
        'right'   => '<path d="M9 6l6 6-6 6"/>',
        'pin'     => '<path d="M12 21s7-6.5 7-12a7 7 0 10-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>',
        'car'     => '<path d="M3 13l2-5a2 2 0 012-1.3h10A2 2 0 0119 8l2 5v5h-3m-12 0H3v-5h18"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>',
        'file'    => '<path d="M14 3H6v18h12V7z"/><path d="M14 3v4h4M9 13h6M9 17h6"/>',
        'calc'    => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 11h2M14 11h2M8 15h2M14 15h2"/>',
        'chat'    => '<path d="M4 5h16v11H8l-4 4z"/>',
        'wrench'  => '<path d="M14 6a4 4 0 005 5l-8 8a2 2 0 01-3-3z"/>',
        'box'     => '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>',
        'star'    => '<path d="M12 3l2.7 5.6 6.3.9-4.5 4.4 1 6.1L12 17l-5.5 3 1-6.1L3 9.5l6.3-.9z"/>',
        'brush'   => '<path d="M18 3l3 3-9 9-3-3z"/><path d="M9 12c-3 0-5 2-5 5v3h3c3 0 5-2 5-5"/>',
        'shield'  => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
        'phone'   => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 005 5L15 12l5 2v4a2 2 0 01-2 2A16 16 0 013 5a2 2 0 012-2z"/>',
        'search'  => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        'trash'   => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        'check'   => '<path d="M5 12l5 5L20 7"/>',
    ];
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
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
