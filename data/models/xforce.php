<?php
/**
 * Mitsubishi Xforce / HEV
 * Foto konfigurator: assets/img/models/xforce/warna/{varian}/{warna}.webp
 * (sumber foto mentah: assets/img/_mentah/xforce/warna/{varian}/{warna}.webp → proses-foto.bat)
 *
 * Key varian : exceed, ultimate, ultimate-premium-package, hev, hev-premium-package
 * Key warna  : blade-silver-metallic, quartz-white-pearl, jet-black-mica,
 *              graphite-gray-metallic, red-metallic, energetic-yellow-metallic
 */
$standar = ['blade-silver-metallic', 'quartz-white-pearl', 'jet-black-mica', 'graphite-gray-metallic'];
$premium = ['Warna Two-Tone', 'Tailgate Spoiler', 'Electric Power Tailgate', 'Power Driver Seat', 'Dynamic Sound Yamaha Premium',
            'Smartphone Wireless Charger', 'Ambient Lighting', 'TPMS', 'Tonneau Cover'];

return [
    'order' => 2, 'name' => 'Xforce / HEV', 'category' => 'SUV', 'badge' => 'Baru',
    'price' => 388000000,             // harga "Mulai dari" dari katalog dealer
    'dp' => '',
    'installment' => '',
    'promo' => 'Big Promo Bulan Ini',
    'tagline' => 'Elevated Urban SUV — kini juga tersedia versi Hybrid.',
    'intro' => 'Compact SUV dengan desain modern dan kabin lapang. Tersedia mesin bensin 1.5L DOHC dan versi HEV (Hybrid Electric Vehicle) yang lebih hemat BBM dan senyap, tanpa perlu dicas. Varian Premium Package hadir dengan warna two-tone dan fitur tambahan.',
    'specs' => ['Mesin' => '1.5L DOHC / Hybrid', 'Transmisi' => 'CVT / e-CVT', 'Penggerak' => '2WD', 'Kapasitas' => '5 Penumpang'],

    'colors' => [
        ['name' => 'Blade Silver Metallic',     'hex' => '#a9adb2'],
        ['name' => 'Quartz White Pearl',        'hex' => '#f1f1ee', 'extra' => 1500000],
        ['name' => 'Jet Black Mica',            'hex' => '#1b1c1e'],
        ['name' => 'Graphite Gray Metallic',    'hex' => '#55595e'],
        ['name' => 'Red Metallic',              'hex' => '#b0121c'],   // khusus Premium Package
        ['name' => 'Energetic Yellow Metallic', 'hex' => '#dcae22'],   // khusus Premium Package
    ],

    // 'price' => null = "Hubungi kami" sampai price list Balikpapan diisi
    // 'colors' = warna yang tersedia untuk varian tsb (sesuai data resmi)
    'variants' => [
        ['name' => 'Exceed',                   'transmission' => 'CVT',   'price' => null, 'colors' => $standar],
        ['name' => 'Ultimate',                 'transmission' => 'CVT',   'price' => null, 'colors' => $standar],
        ['name' => 'Ultimate Premium Package', 'transmission' => 'CVT',   'price' => null, 'features' => $premium],
        ['name' => 'HEV',                      'transmission' => 'e-CVT', 'price' => null, 'colors' => $standar],
        ['name' => 'HEV Premium Package',      'transmission' => 'e-CVT', 'price' => null, 'features' => array_merge($premium, ['Multi Around Monitor'])],
    ],

    'highlights' => [
        ['group' => 'Eksterior',   'title' => 'Desain Two-Tone',            'text' => 'Atap hitam dengan warna bodi pilihan, tersedia pada varian Premium Package.'],
        ['group' => 'Interior',    'title' => 'Frameless Panoramic Roof',   'text' => 'Atap kaca panoramik tanpa bingkai untuk kabin yang lebih lapang dan terang.'],
        ['group' => 'Performa',    'title' => 'Mesin 1.5L DOHC',            'text' => 'Mesin andal dan terpercaya: lebih bertenaga, efisien, dan responsif.'],
        ['group' => 'Performa',    'title' => 'Suspensi yang Disempurnakan','text' => 'Meredam guncangan jalan lebih baik untuk berkendara yang nyaman.'],
        ['group' => 'Keselamatan', 'title' => 'Multi Around Monitor',       'text' => 'Pandangan 360° di sekitar kendaraan untuk membantu parkir dan bermanuver.'],
        ['group' => 'Hybrid',      'title' => 'Hybrid Electric Vehicle',    'text' => 'Khusus HEV: berkendara senyap dengan efisiensi bahan bakar tinggi.'],
        ['group' => 'Hybrid',      'title' => '7 Drive Modes',              'text' => 'Khusus HEV: termasuk mode EV, Charge, dan Tarmac.'],
    ],

    'notes' => [
        'Warna Quartz White Pearl lebih tinggi Rp1.500.000.',
        'Warna Red Metallic & Energetic Yellow Metallic hanya tersedia pada varian Premium Package.',
        'Ketersediaan varian dan warna dapat berbeda tergantung stok di dealer.',
    ],
];
