<?php
/**
 * Loader data model.
 * Setiap model = 1 file di data/models/{slug}.php (nama file = slug = nama folder foto).
 * File berawalan "_" (mis. _contoh.php) diabaikan — dipakai sebagai template.
 * 'price' = harga "Mulai dari". Jika tidak diisi, diambil dari varian termurah.
 * 'key' warna & varian dibuat otomatis dari nama (mis. "Dakar (4x2) AT" -> "dakar-4x2-at").
 */
$models = [];
foreach (glob(__DIR__ . '/models/*.php') as $file) {
    if (basename($file)[0] === '_') continue;
    $m = require $file;
    $m += ['variants' => [], 'colors' => [], 'highlights' => [], 'spec_full' => [], 'notes' => [],
           'video' => '', 'dp' => '', 'installment' => '', 'promo' => '', 'badge' => '', 'intro' => ''];
    $m['slug'] = basename($file, '.php');

    foreach ($m['colors'] as &$c) {
        $c += ['key' => slugify($c['name']), 'extra' => 0];
    }
    foreach ($m['variants'] as &$v) {
        $v += ['key' => slugify($v['name']), 'price' => null, 'transmission' => '', 'colors' => null, 'features' => []];
    }
    unset($c, $v);

    $prices = array_filter(array_column($m['variants'], 'price'));
    $m['price'] = $m['price'] ?? ($prices ? min($prices) : 0);
    $models[] = $m;
}
usort($models, fn($a, $b) => ($a['order'] ?? 99) <=> ($b['order'] ?? 99));
return $models;
