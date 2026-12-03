<?php
/**
 * Router sederhana. Semua URL masuk ke sini (lihat .htaccess).
 * Tambah halaman baru: buat file di /pages lalu daftarkan di $routes.
 */
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$path = trim(substr($path, strlen(BASE_URL) - 1), '/');
$seg  = $path === '' ? [] : explode('/', $path);
$route = $seg[0] ?? '';
$slug  = $seg[1] ?? null;

$routes = [
    ''                => ['home',          'Beranda'],
    'model'           => ['models',        'Model Kendaraan'],
    'bandingkan'      => ['compare',       'Bandingkan Kendaraan'],
    'promo'           => ['promo',         'Promo'],
    'galeri-customer' => ['customer-gallery', 'Galeri Customer'],
    // 'shop'         => ['shop',          'Shop Aksesoris & Suku Cadang'],   // Shop dimatikan sementara
    'test-drive'      => ['test-drive',    'Test Drive'],
    'cari-dealer'     => ['dealer',        'Cari Dealer'],
    'brosur'          => ['brochure',      'Unduh Brosur'],
    'simulasi-kredit' => ['credit',        'Simulasi Kredit'],
    'hubungi-kami'    => ['contact',       'Hubungi Kami'],
    'tentang-kami'    => ['about',         'Tentang Kami'],
];

// Halaman detail: /model/{slug}, /promo/{slug}
$details = [
    'model'  => 'model-detail',
    'promo'  => 'promo-detail',
    // 'shop' => 'product-detail',   // Shop dimatikan sementara
];

if (!isset($routes[$route]) || count($seg) > 2) not_found();

[$page, $title] = $routes[$route];
if ($slug !== null) {
    if (!isset($details[$route])) not_found();
    $page = $details[$route];
}

// Halaman di-render dulu ke buffer agar bisa set $title sebelum header
ob_start();
require __DIR__ . '/pages/' . $page . '.php';
$content = ob_get_clean();

require __DIR__ . '/includes/header.php';
echo $content;
require __DIR__ . '/includes/footer.php';
