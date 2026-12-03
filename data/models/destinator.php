<?php
return [
    'order' => 1, 'name' => 'Destinator', 'category' => 'SUV', 'badge' => 'Baru',
    'price' => 424000000,            // "Mulai dari" — Pricelist Desember 2026 Kaltim (OTR Balikpapan)
    'dp' => '',                      // contoh: '20 Jutaan' — kosong = "Hubungi kami"
    'installment' => '',             // contoh: '5 Jutaan' — kosong = "Call"
    'promo' => '',
    'tagline' => 'SUV 7 penumpang untuk keluarga aktif.',
    'intro' => 'SUV keluarga 7 penumpang dengan mesin turbo, kabin tiga baris yang lega, dan fitur keselamatan lengkap.',
    'specs' => ['Mesin' => '1.5L Turbo', 'Transmisi' => 'CVT', 'Penggerak' => '2WD', 'Kapasitas' => '7 Penumpang'],
    // Foto per warna: assets/img/models/destinator/warna/{varian}/{warna}.webp
    'colors' => [
        ['name' => 'Blade Silver Metallic',  'hex' => '#a9adb2'],
        ['name' => 'Quartz White Pearl',     'hex' => '#f1f1ee', 'extra' => 2500000],   // tambahan harga warna putih
        ['name' => 'Graphite Grey Metallic', 'hex' => '#55595e'],
        ['name' => 'Lunar Blue Mica',        'hex' => '#1b3859'],
        ['name' => 'Jet Black Mica',         'hex' => '#1b1c1e'],
    ],
    // Harga OTR Balikpapan — Pricelist Desember 2026 Kalimantan Timur. 'price' => null = "Hubungi kami"
    'variants' => [
        ['name' => '55 Anniversary',   'transmission' => 'CVT', 'price' => 554500000],   // foto khusus belum ada: tampil foto utama
        ['name' => 'Ultimate Premium', 'transmission' => 'CVT', 'price' => 543000000],
        ['name' => 'Ultimate',         'transmission' => 'CVT', 'price' => 513500000],
        ['name' => 'Exceed',           'transmission' => 'CVT', 'price' => 454000000,
         'colors' => ['blade-silver-metallic', 'quartz-white-pearl', 'graphite-grey-metallic', 'jet-black-mica']],
        ['name' => 'GLS',              'transmission' => 'CVT', 'price' => 424000000,
         'colors' => ['blade-silver-metallic', 'quartz-white-pearl', 'graphite-grey-metallic', 'jet-black-mica']],
    ],

    'highlights' => [
        ['group' => 'Performa',    'icon' => 'gauge',              'title' => 'Mesin 1.5L Turbo',             'text' => 'Mesin turbo bertenaga dipadu transmisi CVT yang halus, responsif di dalam kota maupun perjalanan jauh.'],
        ['group' => 'Interior',    'icon' => 'users',              'title' => 'Kabin 3 Baris untuk 7 Orang',  'text' => 'Ruang lapang untuk seluruh keluarga, dengan baris ketiga yang tetap nyaman diduduki.'],
        ['group' => 'Eksterior',   'icon' => 'car-front',          'title' => 'Desain Dynamic Shield',        'text' => 'Wajah tegas khas Mitsubishi dengan lampu LED yang modern dan berkarakter.'],
        ['group' => 'Performa',    'icon' => 'mountain',           'title' => 'Mode Berkendara & Active Yaw Control', 'text' => 'Pilihan mode untuk jalan basah, kerikil, hingga lumpur, dibantu kontrol traksi agar tetap stabil.'],
        ['group' => 'Teknologi',   'icon' => 'monitor-smartphone', 'title' => 'Layar Besar & Audio Yamaha',   'text' => 'Infotainment layar sentuh lebar dan sistem audio Yamaha pada varian tertentu.'],
        ['group' => 'Keselamatan', 'icon' => 'shield-check',       'title' => 'Fitur Bantuan Pengemudi',      'text' => 'Teknologi keselamatan aktif untuk membantu mencegah tabrakan (varian tertentu).'],
    ],
    'notes' => [
        'Harga Destinator warna Quartz White Pearl lebih tinggi Rp2.500.000.',
    ],
];
