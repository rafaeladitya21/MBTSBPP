<?php
/**
 * Pengaturan utama website.
 * Ubah nama brand, kontak, dan sosial media di sini saja.
 */

define('ROOT', dirname(__DIR__));
date_default_timezone_set('Asia/Makassar');   // WITA (Balikpapan): tanggal berita & tahun di footer

// Base URL otomatis (contoh: /mitsubisi/). Tidak perlu diubah saat pindah folder.
$__base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
define('BASE_URL', $__base);

$SITE = [
    'name'     => 'Dendi – Mitsubishi Balikpapan',
    'logo_text'=> 'Balikpapan',           // teks di samping logo (kosongkan '' bila tidak perlu)
    'tagline'  => 'Drive your Ambition',
    'phone'    => '0813-4769-6529',
    'whatsapp' => '6281347696529',        // format internasional tanpa +
    'email'    => 'dendimitsubishibalikpapan@gmail.com',
    'address'  => 'Balikpapan, Kalimantan Timur',
    'social'   => [
        'Instagram' => 'https://www.instagram.com/dendinur_93',
        'TikTok'    => 'https://www.tiktok.com/@dendie88',
        'YouTube'   => 'https://www.youtube.com/@dendyintervaltutorial',
    ],
    // Password halaman /kelola-berita (tulis & edit berita). WAJIB diganti sebelum website online.
    'admin_password' => 'BeritaDendi#2026',
    // Profil sales (tampil di beranda, Tentang Kami, dan Hubungi Kami)
    'sales'    => [
        'name'   => 'Dendi',
        'role'   => 'Sales Consultant Mitsubishi Balikpapan',
        'bio'    => 'Siap bantu Anda memilih mobil Mitsubishi yang paling pas: info harga & promo terbaru, simulasi kredit, sampai jadwal test drive. Konsultasi gratis lewat WhatsApp.',
        'photo'  => 'sales/dendi-1.webp',   // di assets/img/ (dendi-2.webp = cadangan)
    ],
];
