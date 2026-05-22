<section class="page-title">
    <div class="container">
        <h1 class="fw-bold mb-2">Katalog Produk</h1>
        <p class="text-secondary mb-0">Cari produk UMKM berdasarkan kata kunci dan kategori.</p>
    </div>
</section>
<section class="section-pad pt-4">
    <div class="container">
        <form class="row g-2 mb-4" method="get">
            <div class="col-md-6"><input type="search" class="form-control" name="q" value="<?= html_escape($filters['keyword']); ?>" placeholder="Cari nama produk..."></div>
            <div class="col-md-4">
                <select class="form-select" name="category">
                    <option value="">Semua kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category->id; ?>" <?= $filters['category_id'] == $category->id ? 'selected' : ''; ?>><?= html_escape($category->name); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid"><button class="btn btn-brand"><i class="fa-solid fa-search me-2"></i>Cari</button></div>
        </form>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <?php $img = preg_match('/^https?:\/\//', $product->image) ? $product->image : base_url('uploads/products/' . $product->image); ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card product-card">
                        <img src="<?= $img; ?>" class="card-img-top" alt="<?= html_escape($product->name); ?>">
                        <div class="card-body">
                            <span class="badge badge-soft mb-2"><?= html_escape($product->category_name); ?></span>
                            <h5 class="fw-bold"><?= html_escape($product->name); ?></h5>
                            <p class="text-secondary"><?= character_limiter(strip_tags($product->description), 78); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">Rp <?= number_format($product->price, 0, ',', '.'); ?></span>
                                <a class="btn btn-sm btn-brand" href="<?= site_url('product/' . $product->id); ?>">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$products): ?><div class="col-12"><div class="alert alert-warning">Produk tidak ditemukan.</div></div><?php endif; ?>
        </div>
    </div>
</section>
