<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid"><h1 class="font-weight-bold">Dashboard Admin</h1></div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="small-box bg-warning"><div class="inner"><h3><?= (int) $product_count; ?></h3><p>Total Produk</p></div><div class="icon"><i class="fa-solid fa-box"></i></div></div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-info"><div class="inner"><h3><?= (int) $order_count; ?></h3><p>Total Pesanan</p></div><div class="icon"><i class="fa-solid fa-receipt"></i></div></div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-success"><div class="inner"><h3>Rp <?= number_format($revenue, 0, ',', '.'); ?></h3><p>Omzet</p></div><div class="icon"><i class="fa-solid fa-money-bill-wave"></i></div></div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3 class="card-title font-weight-bold">Pesanan Terbaru</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
                        <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr><td><?= html_escape($order->order_code); ?></td><td><?= html_escape($order->customer_name); ?></td><td>Rp <?= number_format($order->total, 0, ',', '.'); ?></td><td><span class="badge badge-warning"><?= html_escape($order->status); ?></span></td><td><?= date('d M Y H:i', strtotime($order->created_at)); ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (!$orders): ?><tr><td colspan="5" class="text-center text-muted">Belum ada pesanan.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
