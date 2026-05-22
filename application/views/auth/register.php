<section class="page-title">
    <div class="container"><h1 class="fw-bold mb-0">Register</h1></div>
</section>
<section class="section-pad pt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="summary-box p-4">
                    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                    <form method="post">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input name="name" class="form-control" value="<?= set_value('name'); ?>" required></div>
                            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= set_value('email'); ?>" required></div>
                            <div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label">No. HP</label><input name="phone" class="form-control" value="<?= set_value('phone'); ?>" required></div>
                            <div class="col-12"><label class="form-label">Alamat</label><textarea name="address" class="form-control" rows="3"><?= set_value('address'); ?></textarea></div>
                            <div class="col-12"><button class="btn btn-brand w-100">Buat Akun</button></div>
                        </div>
                    </form>
                    <p class="text-center text-secondary mt-3 mb-0">Sudah punya akun? <a href="<?= site_url('auth/login'); ?>">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
