<?php
/**
 * Mitsubishi L100 EV — kendaraan niaga listrik
 * Foto konfigurator: assets/img/models/l100-ev/warna/{varian}/{warna}.webp
 * Spesifikasi di bawah masih ringkas: cocokkan lagi dengan brosur resmi sebelum tayang.
 */
return [
    'order' => 8, 'name' => 'L100 EV', 'category' => 'Niaga', 'badge' => 'Listrik',
    'price' => 323300000,             // "Mulai dari" — harga OTR Jabodetabek di situs resmi, ganti dengan price list Balikpapan
    'dp' => '',
    'installment' => '',
    'promo' => '',
    'tagline' => 'Solusi efisiensi bisnis Anda, 100% listrik.',
    'intro' => 'Kendaraan niaga bertenaga listrik yang efisien dan ramah lingkungan. Bodi blind van yang ringkas memudahkan bermanuver di jalan perkotaan, dengan biaya operasional yang lebih hemat untuk usaha Anda.',
    'specs' => ['Mesin' => 'Motor Listrik', 'Transmisi' => 'Otomatis', 'Penggerak' => '4x2', 'Kapasitas' => '2 Penumpang'],

    'colors' => [
        ['name' => 'White Solid', 'hex' => '#fdfdfd'],
    ],

    // 'price' => null = "Hubungi kami" sampai price list diisi
    'variants' => [
        ['name' => 'Two-Seaters Blind Van', 'transmission' => 'AT', 'price' => null],
    ],

    'highlights' => [
        ['group' => 'Performa',  'icon' => 'zap',              'title' => '100% Listrik',          'text' => 'Tanpa BBM dan tanpa emisi gas buang, cocok untuk operasional harian di dalam kota.'],
        ['group' => 'Efisiensi', 'icon' => 'battery-charging', 'title' => 'Biaya Operasional Rendah', 'text' => 'Biaya energi per kilometer jauh lebih hemat dibanding kendaraan BBM.'],
        ['group' => 'Eksterior', 'icon' => 'car-front',        'title' => 'Bodi Ringkas',          'text' => 'Dimensi kompak, mudah bermanuver dan parkir di jalan sempit.'],
        ['group' => 'Kapasitas', 'icon' => 'package',          'title' => 'Ruang Kargo Blind Van', 'text' => 'Ruang muat tertutup untuk mengangkut barang dengan aman.'],
    ],
];
