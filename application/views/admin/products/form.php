<div class="content-wrapper">
    <section class="content-header"><div class="container-fluid"><h1 class="font-weight-bold"><?= html_escape($title); ?></h1></div></section>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                    <form method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group"><label>Nama Produk</label><input name="name" class="form-control" value="<?= set_value('name', $product->name ?? ''); ?>" required></div>
                                <div class="form-group"><label>Deskripsi</label><textarea name="description" rows="5" class="form-control" required><?= set_value('description', $product->description ?? ''); ?></textarea></div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Kategori</label>
                                    <select name="category_id" class="form-control" required>
                                        <option value="">Pilih kategori</option>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?= $category->id; ?>" <?= set_value('category_id', $product->category_id ?? '') == $category->id ? 'selected' : ''; ?>><?= html_escape($category->name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group"><label>Harga</label><input type="number" name="price" class="form-control" value="<?= set_value('price', $product->price ?? ''); ?>" required></div>
                                <div class="form-group"><label>Stok</label><input type="number" name="stock" class="form-control" value="<?= set_value('stock', $product->stock ?? ''); ?>" required></div>
                                <div class="form-group"><label>Gambar</label><input type="file" name="image" class="form-control-file" accept="image/*"></div>
                                <div class="custom-control custom-switch mb-3">
                                    <input type="checkbox" name="is_featured" value="1" class="custom-control-input" id="featured" <?= set_value('is_featured', $product->is_featured ?? 0) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="featured">Produk unggulan</label>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-warning">Simpan</button>
                        <a href="<?= site_url('admin/products'); ?>" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
