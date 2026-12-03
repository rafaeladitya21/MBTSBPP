<?php
return [
    'order' => 4, 'name' => 'Xpander', 'category' => 'MPV', 'badge' => 'Baru',
    'price' => 318500000,             // "Mulai dari" — Pricelist Desember 2026 Kaltim (OTR Balikpapan)
    'dp' => '20 Jutaan',
    'installment' => '',
    'promo' => '',
    'tagline' => 'MPV keluarga yang lapang dan nyaman.',
    'intro' => 'MPV 7 penumpang dengan kabin lapang, kursi fleksibel, dan suspensi yang nyaman untuk keluarga.',
    'specs' => ['Mesin' => '1.5L MIVEC', 'Transmisi' => 'CVT / 5MT', 'Penggerak' => '2WD', 'Kapasitas' => '7 Penumpang'],
    // Foto per warna: assets/img/models/xpander/warna/{varian}/{warna}.webp
    'colors' => [
        ['name' => 'Blade Silver Metallic', 'hex' => '#a9adb2'],
        ['name' => 'Quartz White Pearl',    'hex' => '#f1f1ee', 'extra' => 1500000],   // tambahan harga warna putih
        ['name' => 'Graphite Grey',         'hex' => '#55595e'],
        ['name' => 'Red Diamond',           'hex' => '#a3141c'],
        ['name' => 'Jet Black Metallic',    'hex' => '#1b1c1e'],
    ],
    // Harga OTR Balikpapan — Pricelist Desember 2026 Kalimantan Timur. 'price' => null = "Hubungi kami"
    'variants' => [
        ['name' => 'Ultimate CVT',      'transmission' => 'CVT', 'price' => 394000000],
        ['name' => 'Ultimate MT',       'transmission' => 'MT',  'price' => 378500000],
        ['name' => 'Exceed Tourer CVT', 'transmission' => 'CVT', 'price' => 348000000, 'colors' => ['blade-silver-metallic', 'quartz-white-pearl', 'jet-black-metallic']],
        ['name' => 'Exceed Tourer MT',  'transmission' => 'MT',  'price' => 338500000, 'colors' => ['blade-silver-metallic', 'quartz-white-pearl', 'jet-black-metallic']],
        ['name' => 'GLS CVT',           'transmission' => 'CVT', 'price' => 329000000, 'colors' => ['blade-silver-metallic', 'quartz-white-pearl', 'jet-black-metallic']],
        ['name' => 'GLS MT',            'transmission' => 'MT',  'price' => 318500000, 'colors' => ['blade-silver-metallic', 'quartz-white-pearl', 'jet-black-metallic']],
    ],

    'highlights' => [
        ['group' => 'Interior',    'icon' => 'users',              'title' => 'Kabin 7 Penumpang Fleksibel', 'text' => 'Kursi baris kedua dan ketiga bisa dilipat, mudah diatur untuk penumpang atau barang bawaan.'],
        ['group' => 'Performa',    'icon' => 'gauge',              'title' => 'Mesin 1.5L MIVEC',            'text' => 'Irit dan responsif, tersedia transmisi CVT yang halus maupun manual 5 percepatan.'],
        ['group' => 'Eksterior',   'icon' => 'car-front',          'title' => 'Desain Dynamic Shield',       'text' => 'Tampilan modern dan berkarakter, berbeda dari MPV kebanyakan.'],
        ['group' => 'Kenyamanan',  'icon' => 'route',              'title' => 'Ground Clearance Tinggi',     'text' => 'Lebih percaya diri melewati jalan rusak, polisi tidur, dan genangan air.'],
        ['group' => 'Teknologi',   'icon' => 'monitor-smartphone', 'title' => 'Head Unit Layar Sentuh',      'text' => 'Terhubung dengan smartphone untuk navigasi, musik, dan telepon (varian tertentu).'],
        ['group' => 'Keselamatan', 'icon' => 'shield-check',       'title' => 'Kontrol Stabilitas & Hill Start Assist', 'text' => 'Membantu menjaga kendaraan tetap stabil dan tidak mundur saat mulai di tanjakan.'],
    ],
    'notes' => [
        'Harga Xpander warna Quartz White Pearl lebih tinggi Rp1.500.000.',
    ],
];
