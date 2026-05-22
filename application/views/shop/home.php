<main>
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge badge-soft rounded-pill px-3 py-2 mb-3">Produk lokal pilihan</span>
                    <h1 class="display-5 fw-bold mb-3">Belanja kebutuhan UMKM dengan cepat dan nyaman.</h1>
                    <p class="lead text-secondary mb-4">Temukan makanan, craft, fashion, dan produk rumahan dari pelaku usaha lokal. Pilih produk, masukkan keranjang, lalu checkout dalam beberapa langkah.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= site_url('product'); ?>" class="btn btn-brand btn-lg"><i class="fa-solid fa-bag-shopping me-2"></i>Lihat Produk</a>
                        <a href="<?= site_url('cart'); ?>" class="btn btn-outline-brand btn-lg"><i class="fa-solid fa-cart-shopping me-2"></i>Keranjang</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-photo"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="badge badge-soft rounded-pill mb-2">Katalog</span>
                    <h2 class="fw-bold mb-0">Produk Unggulan</h2>
                </div>
                <a href="<?= site_url('product'); ?>" class="btn btn-outline-brand">Semua Produk</a>
            </div>
            <div class="row g-4">
                <?php foreach ($featured_products as $product): ?>
                    <?php $img = preg_match('/^https?:\/\//', $product->image) ? $product->image : base_url('uploads/products/' . $product->image); ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card product-card">
                            <img src="<?= $img; ?>" class="card-img-top" alt="<?= html_escape($product->name); ?>">
                            <div class="card-body">
                                <span class="badge badge-soft mb-2"><?= html_escape($product->category_name); ?></span>
                                <h5 class="fw-bold"><?= html_escape($product->name); ?></h5>
                                <p class="text-secondary"><?= character_limiter(strip_tags($product->description), 80); ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="price">Rp <?= number_format($product->price, 0, ',', '.'); ?></span>
                                    <a class="btn btn-sm btn-brand" href="<?= site_url('product/' . $product->id); ?>">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
