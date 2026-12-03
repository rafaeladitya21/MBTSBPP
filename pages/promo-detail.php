<?php
$p = find_by_slug(data('content')['promos'], $slug) ?? not_found();
$title = $p['title'];
$showTerms = true;
?>
<section class="section">
    <div class="container">
        <a href="<?= url('promo') ?>" class="back-link"><?= icon('left', 16) ?> Semua promo</a>
        <?php include ROOT . '/pages/partials/promo-feature.php'; ?>
    </div>
</section>
