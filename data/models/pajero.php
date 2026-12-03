<?php
return [
    'order' => 3, 'name' => 'Pajero', 'category' => 'SUV', 'badge' => 'Baru',
    'price' => 645000000,             // "Mulai dari" — Pricelist Desember 2026 Kaltim (OTR Balikpapan)
    'dp' => '80 Jutaan',
    'installment' => '',
    'promo' => '',
    'tagline' => 'SUV tangguh untuk segala medan.',
    'intro' => 'SUV 7 penumpang dengan mesin diesel bertenaga, sasis tangguh, dan kabin premium untuk perjalanan jauh maupun medan berat.',
    'specs' => ['Mesin' => '2.4L Diesel', 'Transmisi' => 'MT / AT', 'Penggerak' => '4x2 / 4x4', 'Kapasitas' => '7 Penumpang'],

    // Foto per warna: assets/img/models/pajero/warna/{varian}/{warna}.webp
    // key otomatis dari nama: sterling-silver-metallic, quartz-white-pearl, graphite-grey, jet-black-mica
    'colors' => [
        ['name' => 'Sterling Silver Metallic', 'hex' => '#b9bbbe'],
        ['name' => 'Quartz White Pearl',       'hex' => '#f4f4f2', 'extra' => 3000000],   // tambahan harga warna
        ['name' => 'Graphite Grey',            'hex' => '#55595e'],
        ['name' => 'Jet Black Mica',           'hex' => '#1e1f21'],
    ],

    // Harga OTR Balikpapan — Pricelist Desember 2026 Kalimantan Timur. 'price' => null = "Hubungi kami"
    // 'colors' => ['sterling-silver-metallic', ...] (opsional) = batasi warna yang tersedia untuk varian ini
    'variants' => [
        ['name' => 'Dakar Ultimate (4x4) AT', 'transmission' => 'AT', 'price' => 904500000],
        ['name' => 'Dakar Ultimate (4x2) AT', 'transmission' => 'AT', 'price' => 787000000],
        ['name' => 'Dakar (4x2) AT',          'transmission' => 'AT', 'price' => 756500000],
        ['name' => 'GLX (4x4) MT',            'transmission' => 'MT', 'price' => 716000000,
         'colors' => ['sterling-silver-metallic', 'quartz-white-pearl', 'jet-black-mica']],
        ['name' => 'Exceed (4x2) AT',         'transmission' => 'AT', 'price' => 661500000],
        ['name' => 'Exceed (4x2) MT',         'transmission' => 'MT', 'price' => 645000000],
    ],

    // Catatan kecil di bawah harga (opsional)
    'highlights' => [
        ['group' => 'Performa',    'icon' => 'gauge',        'title' => 'Mesin 2.4L MIVEC Turbo Diesel', 'text' => 'Tenaga besar dan torsi tinggi untuk menanjak, menyalip, dan menarik beban dengan mudah.'],
        ['group' => 'Off-Road',    'icon' => 'mountain',     'title' => 'Super Select 4WD-II',           'text' => 'Penggerak 4x4 dengan Off-Road Mode untuk kerikil, lumpur, pasir, dan bebatuan (varian 4x4).'],
        ['group' => 'Performa',    'icon' => 'cog',          'title' => 'Transmisi 8-Speed AT',          'text' => 'Perpindahan gigi halus dan efisien untuk kenyamanan di segala kondisi jalan (varian AT).'],
        ['group' => 'Keselamatan', 'icon' => 'shield-check', 'title' => 'Fitur Keselamatan Aktif',       'text' => 'Bantuan pengereman darurat, peringatan titik buta, dan cruise control adaptif (varian Dakar Ultimate).'],
        ['group' => 'Teknologi',   'icon' => 'scan-eye',     'title' => 'Multi Around Monitor',          'text' => 'Pandangan sekeliling kendaraan untuk parkir dan bermanuver di tempat sempit (varian Dakar).'],
        ['group' => 'Eksterior',   'icon' => 'car-front',    'title' => 'Desain Dynamic Shield',         'text' => 'Tampilan gagah dan berwibawa, siap dibawa ke acara resmi maupun petualangan.'],
    ],
    'notes' => [
        'Harga New Pajero Sport warna Quartz White Pearl lebih tinggi Rp3.000.000.',
        'Varian Dakar & Dakar Ultimate tersedia opsi tambahan audio display 12,6 inci dengan konektivitas smartphone.',
    ],
];
