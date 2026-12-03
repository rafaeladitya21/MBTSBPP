<?php
return [
    'order' => 3, 'name' => 'Pajero', 'category' => 'SUV', 'badge' => 'Baru',
    'price' => 603000000,
    'dp' => '80 Jutaan',
    'installment' => '',
    'promo' => 'Big Promo Bulan Ini',
    'tagline' => 'SUV tangguh untuk segala medan.',
    'intro' => 'SUV 7 penumpang dengan mesin diesel bertenaga, sasis tangguh, dan kabin premium untuk perjalanan jauh maupun medan berat.',
    'specs' => ['Mesin' => '2.4L Diesel', 'Transmisi' => 'MT / AT', 'Penggerak' => '4x2 / 4x4', 'Kapasitas' => '7 Penumpang'],

    // Foto per warna: assets/img/models/pajero/warna/{key}.png
    // key otomatis dari nama: sterling-silver-metallic, quartz-white-pearl, jet-black-mica
    'colors' => [
        ['name' => 'Sterling Silver Metallic', 'hex' => '#b9bbbe'],
        ['name' => 'Quartz White Pearl',       'hex' => '#f4f4f2', 'extra' => 3000000],   // tambahan harga warna
        ['name' => 'Jet Black Mica',           'hex' => '#1e1f21'],
    ],

    // 'price' => null  = tampil "Hubungi kami" sampai price list diisi
    // 'colors' => ['sterling-silver-metallic', ...] (opsional) = batasi warna yang tersedia untuk varian ini
    'variants' => [
        ['name' => 'Dakar Ultimate (4x4) AT', 'transmission' => 'AT', 'price' => null],
        ['name' => 'Dakar (4x2) AT',          'transmission' => 'AT', 'price' => null],
        ['name' => 'Exceed (4x2) AT',         'transmission' => 'AT', 'price' => null],
        ['name' => 'Exceed (4x2) MT',         'transmission' => 'MT', 'price' => null],
        ['name' => 'GLX (4x4) MT',            'transmission' => 'MT', 'price' => null],
    ],

    // Catatan kecil di bawah harga (opsional)
    'notes' => [
        'Harga New Pajero Sport warna Quartz White Pearl lebih tinggi Rp3.000.000.',
        'Varian Dakar & Dakar Ultimate tersedia opsi tambahan audio display 12,6 inci dengan konektivitas smartphone.',
    ],
];
