<?php
/**
 * Mitsubishi L300 — pick up niaga
 * Foto konfigurator: assets/img/models/l300/warna/{varian}/{warna}.webp
 * Spesifikasi di bawah masih ringkas: cocokkan lagi dengan brosur resmi sebelum tayang.
 */
return [
    'order' => 7, 'name' => 'L300', 'category' => 'Niaga', 'badge' => '',
    'price' => 312500000,             // "Mulai dari" — Pricelist Desember 2026 Kaltim (OTR Balikpapan)
    'dp' => '',
    'installment' => '',
    'promo' => '',
    'tagline' => 'Transportasi bisnis yang handal.',
    'intro' => 'Pick up terlaris yang terkenal tangguh dan efisien. Mesin diesel Euro 4 yang bertenaga dan bak yang lapang siap mendukung kelancaran usaha Anda.',
    'specs' => ['Mesin' => '2.2L Diesel', 'Transmisi' => 'MT', 'Penggerak' => '4x2', 'Kapasitas' => '3 Penumpang'],

    'colors' => [
        ['name' => 'Hitam', 'hex' => '#1b1c1e'],
    ],

    // Harga OTR Balikpapan — Pricelist Desember 2026 Kalimantan Timur. 'price' => null = "Hubungi kami"
    'variants' => [
        ['name' => 'Box Aluminium',     'transmission' => 'MT', 'price' => 369500000],   // foto khusus belum ada: tampil foto utama
        ['name' => 'Pick Up Flat Deck', 'transmission' => 'MT', 'price' => 313500000],
        ['name' => 'Cab Chassis',       'transmission' => 'MT', 'price' => 312500000,
         'features' => ['Cab Chassis (BBN Box) — siap dibuatkan karoseri sesuai kebutuhan']],
    ],

    'highlights' => [
        ['group' => 'Performa',  'icon' => 'gauge',    'title' => 'Mesin Diesel Euro 4',       'text' => 'Bertenaga dan irit untuk angkutan barang sehari-hari.'],
        ['group' => 'Kapasitas', 'icon' => 'package',  'title' => 'Bak Lapang',                'text' => 'Tersedia pick up flat deck dan cab chassis yang bisa dibuatkan karoseri sesuai kebutuhan usaha.'],
        ['group' => 'Perawatan', 'icon' => 'wrench',   'title' => 'Perawatan Ekonomis',        'text' => 'Suku cadang mudah didapat dan biaya servis terjangkau, ideal untuk armada usaha.'],
        ['group' => 'Eksterior', 'icon' => 'truck',    'title' => 'Bodi Kokoh & Tahan Lama',   'text' => 'Dikenal tangguh dipakai bertahun-tahun untuk kerja berat.'],
    ],
];
