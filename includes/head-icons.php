<?php /* Favicon, ikon layar utama HP & warna bilah browser. Dipakai website dan /app. */ ?>
    <link rel="icon" href="<?= asset('img/brand/favicon.svg') ?>" type="image/svg+xml">
    <link rel="icon" href="<?= asset('img/brand/favicon-32.png') ?>" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="<?= asset('img/brand/apple-touch-icon.png') ?>">
    <?php if (empty($noManifest)): ?><link rel="manifest" href="<?= asset('site.webmanifest') ?>"><?php endif; ?>
    <meta name="theme-color" content="#ffffff">
    <meta name="apple-mobile-web-app-title" content="<?= e($iconTitle ?? 'Mitsubishi BPP') ?>">
