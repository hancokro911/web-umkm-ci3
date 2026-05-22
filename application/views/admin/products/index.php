<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="font-weight-bold">Manajemen Produk</h1>
            <a href="<?= site_url('admin/products/create'); ?>" class="btn btn-warning"><i class="fa-solid fa-plus mr-1"></i> Tambah Produk</a>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Unggulan</th><th width="150">Aksi</th></tr></thead>
                        <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= html_escape($product->name); ?></td>
                                <td><?= html_escape($product->category_name); ?></td>
                                <td>Rp <?= number_format($product->price, 0, ',', '.'); ?></td>
                                <td><?= (int) $product->stock; ?></td>
                                <td><?= $product->is_featured ? '<span class="badge badge-success">Ya</span>' : '<span class="badge badge-secondary">Tidak</span>'; ?></td>
                                <td>
                                    <a href="<?= site_url('admin/products/edit/' . $product->id); ?>" class="btn btn-sm btn-info"><i class="fa-solid fa-pen"></i></a>
                                    <a href="<?= site_url('admin/products/delete/' . $product->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$products): ?><tr><td colspan="6" class="text-center text-muted">Belum ada produk.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
