<?php
return [
    'order' => 6, 'name' => 'Triton', 'category' => 'Niaga', 'badge' => 'Baru',
    'price' => 420000000,             // "Mulai dari" — Pricelist Desember 2026 Kaltim (OTR Balikpapan)
    'dp' => '',
    'installment' => '',
    'promo' => '',
    'tagline' => 'Pick-up double cabin yang andal.',
    'intro' => 'Pick-up tangguh untuk kerja berat dan medan sulit, tersedia single cab dan double cab.',
    'specs' => ['Mesin' => '2.4L Diesel', 'Transmisi' => 'MT / AT', 'Penggerak' => '4x2 / 4x4', 'Kapasitas' => '2–5 Penumpang'],
    // Foto per warna: assets/img/models/triton/warna/{varian}/{warna}.webp
    'colors' => [
        ['name' => 'White Diamond',          'hex' => '#f4f4f2'],
        ['name' => 'White Solid',            'hex' => '#ffffff'],
        ['name' => 'Blade Silver Metallic',  'hex' => '#a9adb2'],
        ['name' => 'Graphite Grey Metallic', 'hex' => '#55595e'],
        ['name' => 'Black Mica',             'hex' => '#1b1c1e'],
    ],
    // Harga OTR Balikpapan — Pricelist Desember 2026 Kalimantan Timur. 'price' => null = "Hubungi kami"
    // Pricelist: DC = Double Cab, SC = Single Cab ("DC DHX M/T" = HDX Double Cab)
    'variants' => [
        ['name' => 'Ultimate AT Double Cab 4WD', 'transmission' => 'AT', 'price' => 749000000, 'colors' => ['white-diamond', 'graphite-grey-metallic', 'black-mica']],
        ['name' => 'Exceed MT Double Cab 4WD',   'transmission' => 'MT', 'price' => 711000000, 'colors' => ['white-diamond', 'graphite-grey-metallic', 'black-mica']],
        ['name' => 'GLS MT Double Cab 4WD',      'transmission' => 'MT', 'price' => 661000000, 'colors' => ['blade-silver-metallic', 'white-solid', 'black-mica']],
        ['name' => 'HDX MT Double Cab 4WD',      'transmission' => 'MT', 'price' => 639000000, 'colors' => ['blade-silver-metallic', 'white-solid', 'black-mica']],
        ['name' => 'HDX MT Single Cab 4WD',      'transmission' => 'MT', 'price' => 595500000, 'colors' => ['blade-silver-metallic', 'white-solid', 'black-mica']],
        ['name' => 'GLX MT Single Cab 2WD',      'transmission' => 'MT', 'price' => 420000000, 'colors' => ['blade-silver-metallic', 'white-solid', 'black-mica']],
    ],
    'highlights' => [
        ['group' => 'Performa',    'icon' => 'gauge',        'title' => 'Mesin Diesel 2.4L Baru',      'text' => 'Tenaga dan torsi besar untuk kerja berat, versi Bi-Turbo pada varian atas.'],
        ['group' => 'Off-Road',    'icon' => 'mountain',     'title' => 'Penggerak 4WD',               'text' => 'Siap melibas tambang, perkebunan, dan medan berat dengan mode berkendara sesuai kondisi (varian 4WD).'],
        ['group' => 'Kapasitas',   'icon' => 'package',      'title' => 'Bak Kuat & Lapang',           'text' => 'Daya angkut besar untuk kebutuhan usaha maupun petualangan.'],
        ['group' => 'Eksterior',   'icon' => 'truck',        'title' => 'Desain Baru Lebih Gagah',     'text' => 'Bodi kokoh dengan tampilan modern yang tegas di jalan.'],
        ['group' => 'Interior',    'icon' => 'armchair',     'title' => 'Kabin Double Cab Nyaman',     'text' => 'Ruang lega untuk 5 penumpang, nyaman dipakai kerja maupun keluarga (varian Double Cab).'],
        ['group' => 'Keselamatan', 'icon' => 'shield-check', 'title' => 'Kontrol Stabilitas',          'text' => 'Membantu menjaga traksi dan kestabilan di jalan licin maupun saat membawa muatan.'],
    ],
];
