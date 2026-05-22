<section class="page-title">
    <div class="container"><h1 class="fw-bold mb-0">Keranjang Belanja</h1></div>
</section>
<section class="section-pad pt-4">
    <div class="container">
        <?php if ($items): ?>
        <form method="post" action="<?= site_url('cart/update'); ?>">
            <div class="table-responsive summary-box p-3">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Harga</th><th style="width:130px">Qty</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <?php $img = preg_match('/^https?:\/\//', $item->image) ? $item->image : base_url('uploads/products/' . $item->image); ?>
                        <tr>
                            <td><div class="d-flex align-items-center gap-3"><img src="<?= $img; ?>" width="72" height="72" class="rounded object-fit-cover" alt=""><strong><?= html_escape($item->name); ?></strong></div></td>
                            <td>Rp <?= number_format($item->price, 0, ',', '.'); ?></td>
                            <td><input type="number" min="1" name="quantity[<?= $item->id; ?>]" value="<?= (int) $item->quantity; ?>" class="form-control"></td>
                            <td class="fw-bold">Rp <?= number_format($item->price * $item->quantity, 0, ',', '.'); ?></td>
                            <td><a href="<?= site_url('cart/remove/' . $item->id); ?>" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4">
                <button class="btn btn-outline-brand"><i class="fa-solid fa-rotate me-2"></i>Update Keranjang</button>
                <div class="text-md-end">
                    <div class="text-secondary">Total</div>
                    <div class="price fs-3">Rp <?= number_format($total, 0, ',', '.'); ?></div>
                    <a href="<?= site_url('checkout'); ?>" class="btn btn-brand btn-lg mt-2">Checkout</a>
                </div>
            </div>
        </form>
        <?php else: ?>
            <div class="alert alert-warning">Keranjang masih kosong. <a href="<?= site_url('product'); ?>">Mulai belanja</a>.</div>
        <?php endif; ?>
    </div>
</section>
