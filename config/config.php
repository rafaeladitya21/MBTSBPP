<?php
/**
 * Pengaturan utama website.
 * Ubah nama brand, kontak, dan sosial media di sini saja.
 */

define('ROOT', dirname(__DIR__));

// Base URL otomatis (contoh: /mitsubisi/). Tidak perlu diubah saat pindah folder.
$__base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
define('BASE_URL', $__base);

$SITE = [
    'name'     => 'Nama Dealer',          // ganti dengan nama brand / dealer
    'logo_text'=> 'Balikpapan',           // teks di samping logo (kosongkan '' bila tidak perlu)
    'tagline'  => 'Drive your Ambition',
    'phone'    => '0800-000-0000',
    'whatsapp' => '6281200000000',        // format internasional tanpa +
    'email'    => 'info@domain-anda.com',
    'address'  => 'Jl. Contoh Raya No. 1, Jakarta',
    'social'   => [
        'Instagram' => '#',
        'Facebook'  => '#',
        'YouTube'   => '#',
        'TikTok'    => '#',
    ],
];
