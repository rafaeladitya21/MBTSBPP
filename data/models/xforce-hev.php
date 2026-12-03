<?php
/**
 * Mitsubishi Xforce HEV (Hybrid). Versi bensin ada di xforce.php
 * Foto konfigurator: assets/img/models/xforce-hev/warna/{varian}/{warna}.webp
 * (sumber foto mentah: assets/img/_mentah/xforce-hev/warna/{varian}/{warna}.webp → proses-foto.bat)
 *
 * Key varian : hev, hev-premium-package
 * Key warna  : blade-silver-metallic, quartz-white-pearl, jet-black-mica,
 *              graphite-gray-metallic, red-metallic, energetic-yellow-metallic
 */
$standar = ['blade-silver-metallic', 'quartz-white-pearl', 'jet-black-mica', 'graphite-gray-metallic'];
$premium = ['Warna Two-Tone', 'Tailgate Spoiler', 'Electric Power Tailgate', 'Power Driver Seat', 'Dynamic Sound Yamaha Premium',
            'Smartphone Wireless Charger', 'Ambient Lighting', 'TPMS', 'Tonneau Cover', 'Multi Around Monitor'];

return [
    'order' => 2.5, 'name' => 'Xforce HEV', 'category' => 'SUV', 'badge' => 'Hybrid',
    'price' => 462500000,             // "Mulai dari" — Pricelist Desember 2026 Kaltim (OTR Balikpapan)
    'dp' => '',
    'installment' => '',
    'promo' => '',
    'tagline' => 'Elevated Urban SUV — hybrid yang senyap, efisien, dan bertenaga.',
    'intro' => 'Xforce versi HEV (Hybrid Electric Vehicle): lebih hemat BBM dan senyap, tanpa perlu dicas. Tersedia varian HEV dan HEV Premium Package dengan warna two-tone serta fitur tambahan.',
    'specs' => ['Mesin' => 'Hybrid (HEV)', 'Transmisi' => 'e-CVT', 'Penggerak' => '2WD', 'Kapasitas' => '5 Penumpang'],

    'colors' => [
        ['name' => 'Blade Silver Metallic',     'hex' => '#a9adb2'],
        ['name' => 'Quartz White Pearl',        'hex' => '#f1f1ee', 'extra' => 1500000],
        ['name' => 'Jet Black Mica',            'hex' => '#1b1c1e'],
        ['name' => 'Graphite Gray Metallic',    'hex' => '#55595e'],
        ['name' => 'Red Metallic',              'hex' => '#b0121c'],   // khusus HEV Premium Package
        ['name' => 'Energetic Yellow Metallic', 'hex' => '#dcae22'],   // khusus HEV Premium Package
    ],

    // Harga OTR Balikpapan — Pricelist Desember 2026 Kalimantan Timur
    // HEV = "Xforce HEV Ultimate CVT", HEV Premium Package = "Xforce HEV Ultimate Premium CVT" di pricelist
    'variants' => [
        ['name' => 'HEV',                 'transmission' => 'e-CVT', 'price' => 462500000, 'colors' => $standar],
        ['name' => 'HEV Premium Package', 'transmission' => 'e-CVT', 'price' => 492500000, 'features' => $premium],
    ],

    'highlights' => [
        ['group' => 'Hybrid',      'icon' => 'leaf',               'title' => 'Hybrid Electric Vehicle',    'text' => 'Berkendara senyap dengan efisiensi bahan bakar tinggi, tanpa perlu dicas.'],
        ['group' => 'Hybrid',      'icon' => 'circle-gauge',       'title' => '7 Drive Modes',              'text' => 'Termasuk mode EV, Charge, dan Tarmac.'],
        ['group' => 'Eksterior',   'icon' => 'car-front',          'title' => 'Desain Two-Tone',            'text' => 'Atap hitam dengan warna bodi pilihan, tersedia pada varian HEV Premium Package.'],
        ['group' => 'Interior',    'icon' => 'sun',                'title' => 'Frameless Panoramic Roof',   'text' => 'Atap kaca panoramik tanpa bingkai untuk kabin yang lebih lapang dan terang.'],
        ['group' => 'Keselamatan', 'icon' => 'scan-eye',           'title' => 'Multi Around Monitor',       'text' => 'Pandangan 360° di sekitar kendaraan untuk membantu parkir dan bermanuver (HEV Premium Package).'],
        ['group' => 'Teknologi',   'icon' => 'monitor-smartphone', 'title' => 'Layar Lebar & Audio Yamaha', 'text' => 'Layar infotainment besar dan Dynamic Sound Yamaha Premium (varian HEV Premium Package).'],
    ],

    'notes' => [
        'Warna Quartz White Pearl lebih tinggi Rp1.500.000.',
        'Warna Red Metallic & Energetic Yellow Metallic hanya tersedia pada varian HEV Premium Package.',
        'Ketersediaan varian dan warna dapat berbeda tergantung stok di dealer.',
    ],
];
