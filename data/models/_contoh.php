<?php
/**
 * TEMPLATE — salin file ini menjadi data/models/{slug}.php untuk menambah model baru.
 * Nama file = slug = URL (/model/{slug}) = nama folder foto (assets/img/models/{slug}/).
 * File berawalan "_" tidak ditampilkan di website.
 *
 * Foto yang dipakai (taruh foto mentah di assets/img/_mentah/{slug}/ lalu jalankan proses-foto.bat):
 *   thumb.webp       foto mobil latar transparan (kartu, menu, bandingkan)
 *   hero.jpg         banner atas halaman detail
 *   warna/{warna}.webp, warna/{varian}/{warna}.webp  foto per warna (konfigurator)
 *   fitur-1.jpg ...  foto per sorotan fitur, urutan sama dengan 'highlights'
 *   gallery-1.jpg .. galeri (jumlah bebas)
 */
return [
    'order'    => 99,                         // urutan tampil (kecil = duluan)
    'name'     => 'Nama Model',
    'category' => 'SUV',                      // SUV | MPV | Niaga | Elektrifikasi (bebas, otomatis jadi tab)
    'badge'    => 'Baru',                     // label kecil di kartu, '' bila tidak ada
    'tagline'  => 'Kalimat singkat satu baris.',
    'intro'    => 'Paragraf pembuka 2–3 kalimat untuk halaman detail.',
    'video'    => '',                         // ID YouTube, mis. 'dQw4w9WgXcQ' ('' = tidak tampil)

    // 4 spesifikasi utama (kartu, ringkasan, bandingkan)
    'specs' => [
        'Mesin'     => '1.5L',
        'Transmisi' => 'CVT',
        'Penggerak' => '2WD',
        'Kapasitas' => '7 Penumpang',
    ],

    'colors' => [
        ['name' => 'White', 'hex' => '#ffffff'],
        ['name' => 'Black', 'hex' => '#1c1c1c'],
    ],

    // Sorotan fitur. 'group' otomatis jadi tab (Eksterior / Interior / Keselamatan / Teknologi)
    'highlights' => [
        ['group' => 'Eksterior',   'title' => 'Judul fitur', 'text' => 'Penjelasan singkat.'],
        ['group' => 'Interior',    'title' => 'Judul fitur', 'text' => 'Penjelasan singkat.'],
        ['group' => 'Keselamatan', 'title' => 'Judul fitur', 'text' => 'Penjelasan singkat.'],
    ],

    // Varian & harga OTR. 'features' = poin pembeda varian (opsional)
    'variants' => [
        ['name' => 'Tipe A', 'transmission' => 'MT',  'price' => 250000000, 'features' => ['Fitur 1', 'Fitur 2']],
        ['name' => 'Tipe B', 'transmission' => 'CVT', 'price' => 280000000, 'features' => ['Semua fitur Tipe A', 'Fitur 3']],
    ],

    // Spesifikasi lengkap per kelompok (opsional; kalau kosong yang tampil hanya 'specs')
    'spec_full' => [
        'Mesin & Performa' => ['Tipe mesin' => '-', 'Isi silinder (cc)' => '-', 'Tenaga maks.' => '-', 'Torsi maks.' => '-', 'Bahan bakar' => '-'],
        'Dimensi'          => ['P x L x T (mm)' => '-', 'Jarak sumbu roda (mm)' => '-', 'Ground clearance (mm)' => '-'],
        'Kaki-kaki'        => ['Suspensi depan' => '-', 'Suspensi belakang' => '-', 'Ukuran ban' => '-'],
    ],
];
