<?php
return [
    'order' => 5, 'name' => 'Xpander Cross', 'category' => 'MPV', 'badge' => 'Baru',
    'price' => 394500000,             // "Mulai dari" — Pricelist Desember 2026 Kaltim (OTR Balikpapan)
    'dp' => '20 Jutaan',
    'installment' => '',
    'promo' => '',
    'tagline' => 'Crossover MPV dengan gaya SUV.',
    'intro' => 'Kepraktisan MPV 7 penumpang dengan tampilan dan ground clearance ala SUV.',
    'specs' => ['Mesin' => '1.5L MIVEC', 'Transmisi' => 'CVT / 5MT', 'Penggerak' => '2WD', 'Kapasitas' => '7 Penumpang'],
    // Foto per warna: assets/img/models/xpander-cross/warna/{varian}/{warna}.webp
    'colors' => [
        ['name' => 'Blade Silver Metallic',          'hex' => '#a9adb2'],
        ['name' => 'Quartz White Pearl',             'hex' => '#f1f1ee', 'extra' => 1500000],   // tambahan harga warna putih
        ['name' => 'Graphite Grey',                  'hex' => '#55595e'],
        ['name' => 'Green Bronze Metallic',          'hex' => '#736454'],
        ['name' => 'Jet Black Mica',                 'hex' => '#1b1c1e'],
        ['name' => 'Green Bronze Metallic Two Tone', 'hex' => '#736454'],   // atap hitam
        ['name' => 'Quartz White Pearl Two Tone',    'hex' => '#f1f1ee', 'extra' => 1500000],   // atap hitam, tambahan warna putih
    ],
    // Harga OTR Balikpapan — Pricelist Desember 2026 Kalimantan Timur. 'price' => null = "Hubungi kami"
    'variants' => [
        ['name' => 'CVT Plus Two Tone', 'transmission' => 'CVT', 'price' => 424500000,
         'colors' => ['green-bronze-metallic-two-tone', 'quartz-white-pearl-two-tone']],
        ['name' => 'CVT Plus',          'transmission' => 'CVT', 'price' => 419500000,
         'colors' => ['blade-silver-metallic', 'quartz-white-pearl', 'graphite-grey', 'green-bronze-metallic', 'jet-black-mica']],
        ['name' => 'MT',                'transmission' => 'MT',  'price' => 394500000,
         'colors' => ['blade-silver-metallic', 'quartz-white-pearl', 'graphite-grey', 'green-bronze-metallic', 'jet-black-mica']],
    ],

    'highlights' => [
        ['group' => 'Eksterior',   'icon' => 'car-front',          'title' => 'Gaya Crossover Tangguh',      'text' => 'Roof rail, cladding bodi, dan velg besar untuk tampilan yang lebih sporty dan gagah.'],
        ['group' => 'Kenyamanan',  'icon' => 'route',              'title' => 'Ground Clearance Lebih Tinggi', 'text' => 'Lebih leluasa melibas jalan rusak, tanjakan, dan genangan air.'],
        ['group' => 'Interior',    'icon' => 'users',              'title' => 'Kabin 7 Penumpang',           'text' => 'Kabin lapang dan fleksibel untuk keluarga, kursi bisa dilipat sesuai kebutuhan.'],
        ['group' => 'Performa',    'icon' => 'gauge',              'title' => 'Mesin 1.5L MIVEC',            'text' => 'Bertenaga dan irit, dengan pilihan transmisi CVT atau manual.'],
        ['group' => 'Teknologi',   'icon' => 'monitor-smartphone', 'title' => 'Head Unit Layar Sentuh',      'text' => 'Terhubung dengan smartphone untuk hiburan dan navigasi sepanjang perjalanan.'],
        ['group' => 'Keselamatan', 'icon' => 'shield-check',       'title' => 'Kontrol Stabilitas & Hill Start Assist', 'text' => 'Rasa aman ekstra di tikungan, jalan licin, dan tanjakan.'],
    ],
    'notes' => [
        'Harga Xpander Cross warna Quartz White Pearl (termasuk Two Tone) lebih tinggi Rp1.500.000.',
    ],
];
