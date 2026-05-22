<div class="content-wrapper">
    <section class="content-header"><div class="container-fluid"><h1 class="font-weight-bold">Detail Pesanan</h1></div></section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-5">
                    <div class="card"><div class="card-body">
                        <h5 class="font-weight-bold"><?= html_escape($order->order_code); ?></h5>
                        <p class="mb-1"><?= html_escape($order->customer_name); ?></p>
                        <p class="mb-1"><?= html_escape($order->customer_email); ?> / <?= html_escape($order->customer_phone); ?></p>
                        <p class="mb-1"><?= nl2br(html_escape($order->shipping_address)); ?></p>
                        <span class="badge badge-warning"><?= html_escape($order->status); ?></span>
                    </div></div>
                </div>
                <div class="col-md-7">
                    <div class="card"><div class="card-body table-responsive">
                        <table class="table">
                            <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                            <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr><td><?= html_escape($item->product_name); ?></td><td>Rp <?= number_format($item->price, 0, ',', '.'); ?></td><td><?= (int) $item->quantity; ?></td><td>Rp <?= number_format($item->subtotal, 0, ',', '.'); ?></td></tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot><tr><th colspan="3">Total</th><th>Rp <?= number_format($order->total, 0, ',', '.'); ?></th></tr></tfoot>
                        </table>
                        <a href="<?= site_url('admin/orders'); ?>" class="btn btn-secondary">Kembali</a>
                    </div></div>
                </div>
            </div>
        </div>
    </section>
</div>
