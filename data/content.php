<?php
/**
 * Konten: banner hero, promo, dealer.
 * Gambar banner : assets/img/banners/{file}       (1920x900)
 * Gambar promo  : assets/img/promo/{slug}.jpg      (1200x675)
 */
return [
    // Slide beranda. 'image' & 'logo' relatif ke assets/img/. 'logo' (opsional) = logo model putih,
    // tampil menggantikan judul teks. Banner & logo diambil dari situs resmi Mitsubishi Motors Indonesia.
    'hero' => [
        ['image' => 'banners/xforce-hev.jpg',          'logo' => 'banners/xforce-hev-logo.webp',           'eyebrow' => 'Car of the Year 2026', 'title' => 'New Xforce HEV', 'text' => 'Elevated Urban SUV — hybrid yang senyap, efisien, dan bertenaga.', 'cta' => 'Jelajahi Xforce HEV', 'link' => 'model/xforce-hev'],
        ['image' => 'models/destinator/hero.jpg',      'logo' => 'models/destinator/logo-white.png',       'eyebrow' => 'Baru',                 'title' => 'Destinator',     'text' => 'Premium Family SUV — 7 penumpang untuk keluarga yang aktif.', 'cta' => 'Selengkapnya', 'link' => 'model/destinator'],
        ['image' => 'models/pajero/hero.jpg',          'logo' => 'models/pajero/logo-white.webp',          'eyebrow' => 'SUV',                  'title' => 'New Pajero Sport', 'text' => 'Jelajahi petualangan tanpa batas.', 'cta' => 'Selengkapnya', 'link' => 'model/pajero'],
        ['image' => 'models/xpander/hero.jpg',         'logo' => 'models/xpander/logo-white.webp',         'eyebrow' => 'MPV',                  'title' => 'Xpander',        'text' => 'Take Control, Stay Ahead.', 'cta' => 'Selengkapnya', 'link' => 'model/xpander'],
        ['image' => 'models/xpander-cross/hero.jpg',   'logo' => 'models/xpander-cross/logo-white.webp',   'eyebrow' => 'Crossover MPV',        'title' => 'Xpander Cross',  'text' => 'Step Up Your Adventure Level.', 'cta' => 'Selengkapnya', 'link' => 'model/xpander-cross'],
        ['image' => 'models/triton/hero.jpg',          'logo' => 'models/triton/logo-white.webp',          'eyebrow' => 'Pick-up',              'title' => 'Triton',         'text' => 'Nyalakan jiwa petualangmu.', 'cta' => 'Selengkapnya', 'link' => 'model/triton'],
        ['image' => 'models/l300/hero.jpg',            'logo' => 'models/l300/logo-white.webp',            'eyebrow' => 'Niaga',                'title' => 'L300',           'text' => 'Transportasi bisnis yang handal.', 'cta' => 'Selengkapnya', 'link' => 'model/l300'],
        ['image' => 'models/l100-ev/hero.jpg',         'logo' => 'models/l100-ev/logo-white.webp',         'eyebrow' => 'Niaga Listrik',        'title' => 'L100 EV',        'text' => 'Solusi efisiensi bisnis Anda, 100% listrik.', 'cta' => 'Selengkapnya', 'link' => 'model/l100-ev'],
    ],

    // Promo aktif. Gambar: assets/img/promo/{slug}.jpg (poster persegi boleh). 'model' = slug model terkait.
    'promos' => [
        [
            'slug'    => 'xpander-exceed-tourer',
            'title'   => 'Xpander Exceed Tourer',
            'tagline' => 'Semua bisa nyaman dengan promo unggulan.',
            'period'  => 'Periode terbatas',
            'model'   => 'xpander',
            'excerpt' => 'DP ringan, bunga 0%, gratis servis berkala, plus cashback untuk Xpander Exceed Tourer.',
            // [angka besar, keterangan]
            'offers'  => [
                ['10%',       'DP mulai'],
                ['0%',        'Bunga hingga 1 tahun'],
                ['50.000 km', 'Gratis servis berkala / 4 tahun'],
                ['Jutaan',    'Cashback rupiah'],
            ],
            'terms'   => [
                '*Syarat & ketentuan berlaku, tergantung program leasing dan stok di dealer.',
                'Promo dapat berubah sewaktu-waktu tanpa pemberitahuan.',
                'Hubungi Mas Dendi untuk detail promo dan simulasi kredit terbaru.',
            ],
        ],
    ],

    'dealers' => [
        ['name' => 'Dealer Jakarta Pusat', 'city' => 'Jakarta',  'address' => 'Jl. Contoh No. 10, Jakarta Pusat', 'phone' => '021-000-0001', 'services' => ['Sales', 'Service', 'Sparepart']],
        ['name' => 'Dealer Jakarta Selatan', 'city' => 'Jakarta', 'address' => 'Jl. Contoh No. 22, Jakarta Selatan', 'phone' => '021-000-0002', 'services' => ['Sales', 'Service']],
        ['name' => 'Dealer Bekasi',        'city' => 'Bekasi',   'address' => 'Jl. Contoh No. 5, Bekasi',          'phone' => '021-000-0003', 'services' => ['Sales', 'Service', 'Sparepart', 'Bodi & Cat']],
        ['name' => 'Dealer Bandung',       'city' => 'Bandung',  'address' => 'Jl. Contoh No. 8, Bandung',         'phone' => '022-000-0004', 'services' => ['Sales', 'Service', 'Sparepart']],
        ['name' => 'Dealer Surabaya',      'city' => 'Surabaya', 'address' => 'Jl. Contoh No. 3, Surabaya',        'phone' => '031-000-0005', 'services' => ['Sales', 'Service']],
    ],
];
