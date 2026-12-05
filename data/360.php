<?php
/**
 * Pratinjau 360° per model, sumber dari situs resmi Mitsubishi Motors Indonesia.
 *
 * exterior: tampilan putar 360° asli (Sirv). Frame-nya SUDAH disalin ke assets/img/models/{slug}/360/NN.webp
 *           dan diputar oleh viewer situs ini sendiri (Sirv menolak di-embed dari domain lain).
 *           URL di sini hanya catatan sumber, untuk mengunduh ulang kalau resminya berganti.
 * interior: panorama kabin 360° (pano2vr), ditampilkan lewat iframe saat pengunjung menekan "Masuk ke kabin".
 *
 * null = belum ada versi 360° resmi → halaman memakai foto fitur Eksterior/Interior dari data/fitur/{slug}.php.
 */
$sirv = 'https://andshant.sirv.com/';
$pano = 'https://api-web.mitsubishi-motors.co.id/panorama-player/';

return [
    'destinator'    => ['exterior' => $sirv . 'destinator/product.spin',                 'interior' => null],
    'xforce'        => ['exterior' => $sirv . 'new-xforce-di/new-xforce-ice-v2.spin',    'interior' => null],
    'xforce-hev'    => ['exterior' => $sirv . 'new-xforce/product.spin',                 'interior' => $pano . 'new-xforce-hev'],
    'pajero'        => ['exterior' => $sirv . 'pajero-sport-26my/pajero-sport-26my.spin', 'interior' => 'https://api-web.mitsubishi-motors.co.id/assets/panorama-player/new-pajero-sport-interior.html'],
    'xpander'       => ['exterior' => $sirv . 'xpander/product.spin',                    'interior' => $pano . 'xpander'],
    'xpander-cross' => ['exterior' => $sirv . 'xpander-cross/product.spin',              'interior' => $pano . 'xpander-cross'],
    'triton'        => ['exterior' => $sirv . 'triton/product.spin',                     'interior' => null],
    'l300'          => ['exterior' => $sirv . 'l300/product.spin',                       'interior' => $pano . 'l300'],
    'l100-ev'       => ['exterior' => null,                                              'interior' => null],
];
