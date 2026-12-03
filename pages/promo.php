<?php $promos = data('content')['promos']; ?>
<section class="page-head">
    <div class="container">
        <h1>Promo</h1>
        <p>Penawaran spesial bulan ini. Klaim langsung lewat WhatsApp.</p>
    </div>
</section>
<section class="section pt-0">
    <div class="container">
        <?php foreach ($promos as $p): $showTerms = true; ?>
            <?php include ROOT . '/pages/partials/promo-feature.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
