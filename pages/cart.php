<section class="page-head">
    <div class="container">
        <h1>Keranjang</h1>
    </div>
</section>

<section class="section pt-0">
    <div class="container cart-layout">
        <div>
            <div class="cart-list" data-cart-list></div>
            <div class="empty" data-cart-empty hidden>
                Keranjang Anda masih kosong.<br>
                <a href="<?= url('shop') ?>" class="btn btn-primary mt">Mulai Belanja</a>
            </div>
        </div>
        <aside class="summary" data-cart-summary>
            <h3>Ringkasan</h3>
            <div class="summary-row"><span>Subtotal</span><strong data-cart-subtotal>Rp0</strong></div>
            <div class="summary-row muted"><span>Ongkos kirim</span><span>Dihitung saat checkout</span></div>
            <a href="<?= url('checkout') ?>" class="btn btn-primary btn-block mt">Lanjut ke Checkout</a>
            <a href="<?= url('shop') ?>" class="btn btn-ghost btn-block">Lanjut Belanja</a>
        </aside>
    </div>
</section>
