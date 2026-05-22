<?php $img = preg_match('/^https?:\/\//', $product->image) ? $product->image : base_url('uploads/products/' . $product->image); ?>
<section class="page-title">
    <div class="container">
        <a href="<?= site_url('product'); ?>" class="text-decoration-none text-warning"><i class="fa-solid fa-arrow-left me-2"></i>Kembali ke katalog</a>
    </div>
</section>
<section class="section-pad pt-4">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6"><img src="<?= $img; ?>" class="img-fluid rounded-3 shadow" alt="<?= html_escape($product->name); ?>"></div>
            <div class="col-lg-6">
                <span class="badge badge-soft mb-3"><?= html_escape($product->category_name); ?></span>
                <h1 class="fw-bold"><?= html_escape($product->name); ?></h1>
                <div class="price fs-2 mb-3">Rp <?= number_format($product->price, 0, ',', '.'); ?></div>
                <p class="text-secondary"><?= nl2br(html_escape($product->description)); ?></p>
                <p class="mb-4"><strong>Stok:</strong> <?= (int) $product->stock; ?></p>
                <form method="post" action="<?= site_url('cart/add/' . $product->id); ?>" class="d-flex gap-2">
                    <input type="number" min="1" max="<?= (int) $product->stock; ?>" name="quantity" value="1" class="form-control" style="max-width:110px">
                    <button class="btn btn-brand btn-lg" <?= $product->stock <= 0 ? 'disabled' : ''; ?>><i class="fa-solid fa-cart-plus me-2"></i>Tambah Keranjang</button>
                </form>
            </div>
        </div>
    </div>
</section>
