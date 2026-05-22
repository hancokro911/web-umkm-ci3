<section class="page-title">
    <div class="container"><h1 class="fw-bold mb-0">Checkout</h1></div>
</section>
<section class="section-pad pt-4">
    <div class="container">
        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
        <div class="row g-4">
            <div class="col-lg-7">
                <form method="post" class="summary-box p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" name="customer_name" value="<?= set_value('customer_name', $user['name'] ?? ''); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="customer_email" value="<?= set_value('customer_email', $user['email'] ?? ''); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">No. WhatsApp</label><input class="form-control" name="customer_phone" value="<?= set_value('customer_phone'); ?>" required></div>
                        <div class="col-12"><label class="form-label">Alamat Pengiriman</label><textarea class="form-control" name="shipping_address" rows="4" required><?= set_value('shipping_address'); ?></textarea></div>
                        <div class="col-12"><label class="form-label">Catatan</label><textarea class="form-control" name="notes" rows="3"><?= set_value('notes'); ?></textarea></div>
                        <div class="col-12"><button class="btn btn-brand btn-lg"><i class="fa-solid fa-paper-plane me-2"></i>Buat Pesanan</button></div>
                    </div>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="summary-box p-4">
                    <h5 class="fw-bold mb-3">Ringkasan</h5>
                    <?php foreach ($items as $item): ?>
                        <div class="d-flex justify-content-between border-bottom py-2"><span><?= html_escape($item->name); ?> x <?= (int) $item->quantity; ?></span><strong>Rp <?= number_format($item->price * $item->quantity, 0, ',', '.'); ?></strong></div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between align-items-center pt-3"><span>Total</span><span class="price fs-4">Rp <?= number_format($total, 0, ',', '.'); ?></span></div>
                    <p class="small text-secondary mt-3 mb-0">Pembayaran bisa dikonfirmasi admin melalui WhatsApp setelah pesanan dibuat.</p>
                </div>
            </div>
        </div>
    </div>
</section>
