<?php
/**
 * Router sederhana. Semua URL masuk ke sini (lihat .htaccess).
 * Tambah halaman baru: buat file di /pages lalu daftarkan di $routes.
 */
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/app.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$path = trim(substr($path, strlen(BASE_URL) - 1), '/');
$seg  = $path === '' ? [] : explode('/', $path);
$route = $seg[0] ?? '';
$slug  = $seg[1] ?? null;

// Alamat lama halaman admin -> /app
if ($route === 'kelola-berita') {
    $q = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . url('app') . ($q !== '' ? '?' . $q : ''), true, 301);
    exit;
}

$routes = [
    ''                => ['home',          'Beranda'],
    'model'           => ['models',        'Model Kendaraan'],
    'bandingkan'      => ['compare',       'Bandingkan Kendaraan'],
    'promo'           => ['promo',         'Promo'],
    'galeri-customer' => ['customer-gallery', 'Galeri Customer'],
    'berita'          => ['news',          'Berita'],
    'app'             => ['news-admin',    'App'],          // dashboard admin: pesan masuk, statistik, berita, galeri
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
    'berita' => 'news-detail',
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

if ($route === 'app') {
    // App punya tampilan sendiri (menu samping), tanpa header & footer website
    require __DIR__ . '/includes/app-header.php';
    echo $content;
    require __DIR__ . '/includes/app-footer.php';
    exit;
}

require __DIR__ . '/includes/header.php';
echo $content;
require __DIR__ . '/includes/footer.php';

// Catat kunjungan setelah halaman terkirim (404 tidak sampai ke sini)
if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
track_visit('/' . $path, (string) $title);
