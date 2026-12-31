<?php
/**
 * Kerangka /app: menu samping (desktop) / menu bawah (HP). Tanpa header & footer website.
 * Variabel dari pages/news-admin.php: $view, $logged, $csrf, $self, $mcount.
 */
$nav = [
    'dashboard' => ['', 'layout-dashboard', 'Dashboard'],
    'pesan'     => ['?pesan=semua', 'inbox', 'Pesan Masuk'],
    'berita'    => ['?berita=1', 'newspaper', 'Berita'],
    'galeri'    => ['?galeri=1', 'images', 'Galeri Customer'],
];
$unread = (int) ($mcount['baru'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title) ?> · App <?= e($SITE['name']) ?></title>
<?php $noManifest = true; $iconTitle = 'App Dendi'; require __DIR__ . '/head-icons.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=<?= filemtime(ROOT . '/assets/css/style.css') ?>">
</head>
<body class="app<?= $logged ? ' is-in' : '' ?>">
<?php if ($logged): ?>
    <aside class="app-side">
        <a href="<?= e($self) ?>" class="app-brand"><?= brand_logo() ?><span class="app-tag">App</span></a>
        <nav class="app-nav" aria-label="Menu app">
            <?php foreach ($nav as $k => [$q, $ic, $label]): ?>
                <a href="<?= e($self . $q) ?>"<?= $view === $k ? ' class="is-active" aria-current="page"' : '' ?>>
                    <?= icon($ic, 19) ?><span><?= e($label) ?></span>
                    <?php if ($k === 'pesan' && $unread): ?><b class="app-badge" data-app-unread><?= $unread ?></b><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="app-side-foot">
            <a href="<?= url() ?>" target="_blank"><?= icon('external-link', 17) ?><span>Lihat website</span></a>
            <form method="post" action="<?= e($self) ?>">
                <input type="hidden" name="act" value="logout">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <button><?= icon('log-out', 17) ?><span>Keluar</span></button>
            </form>
        </div>
    </aside>
    <nav class="app-tabbar" aria-label="Menu app">
        <?php foreach ($nav as $k => [$q, $ic, $label]): ?>
            <a href="<?= e($self . $q) ?>"<?= $view === $k ? ' class="is-active" aria-current="page"' : '' ?>>
                <span class="app-tab-ico"><?= icon($ic, 21) ?><?php if ($k === 'pesan' && $unread): ?><b class="app-badge" data-app-unread><?= $unread ?></b><?php endif; ?></span>
                <span><?= e($k === 'galeri' ? 'Galeri' : ($k === 'pesan' ? 'Pesan' : $label)) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>
<main class="app-main">
