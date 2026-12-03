<?php
$models = data('models');
$selected = find_by_slug($models, $_GET['model'] ?? '') ?? $models[0];
$price = (int) ($_GET['harga'] ?? $selected['price']);
?>
<section class="page-head">
    <div class="container">
        <h1>Simulasi Kredit</h1>
        <p>Perkiraan cicilan bulanan. Angka final mengikuti ketentuan leasing.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container cart-layout" data-credit>
        <div class="form-card">
            <div class="form-grid">
                <label class="field full"><span>Model</span>
                    <select class="input" data-credit-model>
                        <?php foreach ($models as $m):
                            // Belum ada price list per varian → pakai harga "Mulai dari"
                            $opts = array_filter($m['variants'], fn($v) => $v['price']) ?: [['name' => '(mulai dari)', 'price' => $m['price']]]; ?>
                            <optgroup label="Mitsubishi <?= e($m['name']) ?>">
                                <?php foreach ($opts as $v): ?>
                                    <option value="<?= $v['price'] ?>"<?= $m['slug'] === $selected['slug'] && $v['price'] === $price ? ' selected' : '' ?>><?= e($m['name'] . ' ' . $v['name']) ?> — <?= rupiah($v['price']) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field full"><span>Uang muka (DP): <strong data-dp-label>20%</strong></span>
                    <input type="range" min="10" max="60" step="5" value="20" data-credit-dp>
                </label>
                <label class="field"><span>Tenor</span>
                    <select class="input" data-credit-tenor>
                        <option value="12">1 tahun</option><option value="24">2 tahun</option><option value="36" selected>3 tahun</option><option value="48">4 tahun</option><option value="60">5 tahun</option>
                    </select>
                </label>
                <label class="field"><span>Bunga flat / tahun (%)</span>
                    <input class="input" type="number" step="0.1" value="4.5" data-credit-rate>
                </label>
            </div>
        </div>
        <aside class="summary">
            <h3>Hasil Simulasi</h3>
            <div class="summary-row"><span>Harga OTR</span><span data-out-price>–</span></div>
            <div class="summary-row"><span>Uang muka</span><span data-out-dp>–</span></div>
            <div class="summary-row"><span>Pokok hutang</span><span data-out-loan>–</span></div>
            <div class="summary-row total"><span>Cicilan / bulan</span><strong data-out-monthly>–</strong></div>
            <a href="<?= url('hubungi-kami?topik=Pengajuan+Kredit') ?>" class="btn btn-primary btn-block mt">Ajukan Kredit</a>
        </aside>
    </div>
</section>
