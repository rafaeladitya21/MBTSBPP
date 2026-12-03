<?php
/**
 * Mitsubishi Xforce (bensin). Versi hybrid ada di xforce-hev.php
 * Foto konfigurator: assets/img/models/xforce/warna/{varian}/{warna}.webp
 * (sumber foto mentah: assets/img/_mentah/xforce/warna/{varian}/{warna}.webp → proses-foto.bat)
 *
 * Key varian : exceed, ultimate, ultimate-premium-package
 * Key warna  : blade-silver-metallic, quartz-white-pearl, jet-black-mica,
 *              graphite-gray-metallic, red-metallic, energetic-yellow-metallic
 */
$standar = ['blade-silver-metallic', 'quartz-white-pearl', 'jet-black-mica', 'graphite-gray-metallic'];
$premium = ['Warna Two-Tone', 'Tailgate Spoiler', 'Electric Power Tailgate', 'Power Driver Seat', 'Dynamic Sound Yamaha Premium',
            'Smartphone Wireless Charger', 'Ambient Lighting', 'TPMS', 'Tonneau Cover'];

return [
    'order' => 2, 'name' => 'Xforce', 'category' => 'SUV', 'badge' => 'Baru',
    'price' => 390000000,             // "Mulai dari" — Pricelist Desember 2026 Kaltim (OTR Balikpapan)
    'dp' => '',
    'installment' => '',
    'promo' => '',
    'tagline' => 'Elevated Urban SUV — desain modern, kabin lapang.',
    'intro' => 'Compact SUV dengan desain modern dan kabin lapang, bermesin bensin 1.5L DOHC yang andal dan efisien. Varian Premium Package hadir dengan warna two-tone dan fitur tambahan. Ingin versi hybrid? Lihat Xforce HEV.',
    'specs' => ['Mesin' => '1.5L DOHC', 'Transmisi' => 'CVT', 'Penggerak' => '2WD', 'Kapasitas' => '5 Penumpang'],

    'colors' => [
        ['name' => 'Blade Silver Metallic',     'hex' => '#a9adb2'],
        ['name' => 'Quartz White Pearl',        'hex' => '#f1f1ee', 'extra' => 1500000],
        ['name' => 'Jet Black Mica',            'hex' => '#1b1c1e'],
        ['name' => 'Graphite Gray Metallic',    'hex' => '#55595e'],
        ['name' => 'Red Metallic',              'hex' => '#b0121c'],   // khusus Premium Package
        ['name' => 'Energetic Yellow Metallic', 'hex' => '#dcae22'],   // khusus Premium Package
    ],

    // Harga OTR Balikpapan — Pricelist Desember 2026 Kalimantan Timur. 'price' => null = "Hubungi kami"
    // 'colors' = warna yang tersedia untuk varian tsb (sesuai data resmi)
    'variants' => [
        ['name' => 'Exceed',                   'transmission' => 'CVT', 'price' => 390000000, 'colors' => $standar],
        ['name' => 'Ultimate',                 'transmission' => 'CVT', 'price' => 401000000, 'colors' => $standar],
        ['name' => 'Ultimate Premium Package', 'transmission' => 'CVT', 'price' => 426000000, 'features' => $premium],
    ],

    'highlights' => [
        ['group' => 'Interior',    'icon' => 'sun',                'title' => 'Frameless Panoramic Roof',   'text' => 'Atap kaca panoramik tanpa bingkai untuk kabin yang lebih lapang dan terang.'],
        ['group' => 'Eksterior',   'icon' => 'car-front',          'title' => 'Desain Two-Tone',            'text' => 'Atap hitam dengan warna bodi pilihan, tersedia pada varian Premium Package.'],
        ['group' => 'Performa',    'icon' => 'gauge',              'title' => 'Mesin 1.5L DOHC',            'text' => 'Mesin andal dan terpercaya: lebih bertenaga, efisien, dan responsif.'],
        ['group' => 'Performa',    'icon' => 'route',              'title' => 'Suspensi yang Disempurnakan','text' => 'Meredam guncangan jalan lebih baik untuk berkendara yang nyaman.'],
        ['group' => 'Teknologi',   'icon' => 'monitor-smartphone', 'title' => 'Layar Lebar & Audio Yamaha', 'text' => 'Layar infotainment besar dan Dynamic Sound Yamaha Premium (varian Premium Package).'],
        ['group' => 'Kenyamanan',  'icon' => 'sparkles',           'title' => 'Ambient Lighting',           'text' => 'Pencahayaan kabin yang menambah suasana mewah di malam hari (varian Premium Package).'],
    ],

    'notes' => [
        'Warna Quartz White Pearl lebih tinggi Rp1.500.000.',
        'Warna Red Metallic & Energetic Yellow Metallic hanya tersedia pada varian Premium Package.',
        'Ketersediaan varian dan warna dapat berbeda tergantung stok di dealer.',
    ],
];
