<?php
/**
 * Konten: banner hero, promo, dealer.
 * Gambar banner : assets/img/banners/{file}       (1920x900)
 * Gambar promo  : assets/img/promo/{slug}.jpg      (1200x675)
 */
return [
    'hero' => [
        ['image' => 'banners/hero-1.jpg', 'eyebrow' => 'Car of the Year 2026', 'title' => 'Drive your Ambition', 'text' => 'Jelajahi Xforce HEV, hybrid yang efisien dan bertenaga.', 'cta' => 'Jelajahi Xforce / HEV', 'link' => 'model/xforce'],
        ['image' => 'banners/hero-2.jpg', 'eyebrow' => 'Baru', 'title' => 'Destinator', 'text' => 'SUV 7 penumpang untuk keluarga yang aktif.', 'cta' => 'Selengkapnya', 'link' => 'model/destinator'],
        ['image' => 'banners/hero-3.jpg', 'eyebrow' => 'Shop Online', 'title' => 'Aksesoris Resmi', 'text' => 'Belanja aksesoris dan suku cadang asli, kirim ke rumah.', 'cta' => 'Belanja Sekarang', 'link' => 'shop'],
    ],

    'promos' => [
        ['slug' => 'promo-akhir-tahun', 'title' => 'Promo Akhir Tahun', 'period' => '1 – 31 Desember 2026', 'excerpt' => 'Bunga 0% hingga 3 tahun dan gratis asuransi untuk model pilihan.'],
        ['slug' => 'referral-program', 'title' => 'Referral Program', 'period' => 'Sepanjang 2026', 'excerpt' => 'Ajak teman membeli kendaraan baru dan dapatkan hadiah menarik.'],
        ['slug' => 'gratis-servis-berkala', 'title' => 'Gratis Servis Berkala', 'period' => 'Sepanjang 2026', 'excerpt' => 'Gratis jasa & suku cadang servis berkala hingga 50.000 km.'],
    ],

    'dealers' => [
        ['name' => 'Dealer Jakarta Pusat', 'city' => 'Jakarta',  'address' => 'Jl. Contoh No. 10, Jakarta Pusat', 'phone' => '021-000-0001', 'services' => ['Sales', 'Service', 'Sparepart']],
        ['name' => 'Dealer Jakarta Selatan', 'city' => 'Jakarta', 'address' => 'Jl. Contoh No. 22, Jakarta Selatan', 'phone' => '021-000-0002', 'services' => ['Sales', 'Service']],
        ['name' => 'Dealer Bekasi',        'city' => 'Bekasi',   'address' => 'Jl. Contoh No. 5, Bekasi',          'phone' => '021-000-0003', 'services' => ['Sales', 'Service', 'Sparepart', 'Bodi & Cat']],
        ['name' => 'Dealer Bandung',       'city' => 'Bandung',  'address' => 'Jl. Contoh No. 8, Bandung',         'phone' => '022-000-0004', 'services' => ['Sales', 'Service', 'Sparepart']],
        ['name' => 'Dealer Surabaya',      'city' => 'Surabaya', 'address' => 'Jl. Contoh No. 3, Surabaya',        'phone' => '031-000-0005', 'services' => ['Sales', 'Service']],
    ],
];
