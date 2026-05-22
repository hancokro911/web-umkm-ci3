<div class="content-wrapper">
    <section class="content-header"><div class="container-fluid"><h1 class="font-weight-bold">Manajemen Pesanan</h1></div></section>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kontak</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= html_escape($order->order_code); ?></td>
                                <td><?= html_escape($order->customer_name); ?></td>
                                <td><?= html_escape($order->customer_phone); ?></td>
                                <td>Rp <?= number_format($order->total, 0, ',', '.'); ?></td>
                                <td>
                                    <form method="post" class="d-flex">
                                        <input type="hidden" name="order_id" value="<?= $order->id; ?>">
                                        <select name="status" class="form-control form-control-sm mr-2">
                                            <?php foreach (array('pending','paid','processing','shipped','completed','cancelled') as $status): ?>
                                                <option value="<?= $status; ?>" <?= $order->status === $status ? 'selected' : ''; ?>><?= ucfirst($status); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="btn btn-sm btn-warning"><i class="fa-solid fa-check"></i></button>
                                    </form>
                                </td>
                                <td><a href="<?= site_url('admin/orders/detail/' . $order->id); ?>" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$orders): ?><tr><td colspan="6" class="text-center text-muted">Belum ada pesanan.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
