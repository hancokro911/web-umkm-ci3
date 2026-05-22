<section class="page-title">
    <div class="container"><h1 class="fw-bold mb-0">Pesanan Berhasil</h1></div>
</section>
<section class="section-pad pt-4">
    <div class="container">
        <div class="summary-box p-5 text-center">
            <i class="fa-solid fa-circle-check text-success display-4 mb-3"></i>
            <h2 class="fw-bold">Terima kasih, <?= html_escape($order->customer_name); ?>!</h2>
            <p class="text-secondary">Kode pesanan Anda: <strong><?= html_escape($order->order_code); ?></strong></p>
            <p class="price fs-3">Rp <?= number_format($order->total, 0, ',', '.'); ?></p>
            <a href="<?= site_url('product'); ?>" class="btn btn-brand">Belanja Lagi</a>
        </div>
    </div>
</section>
