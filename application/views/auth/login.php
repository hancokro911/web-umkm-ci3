<section class="page-title">
    <div class="container"><h1 class="fw-bold mb-0">Login</h1></div>
</section>
<section class="section-pad pt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="summary-box p-4">
                    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                    <form method="post">
                        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= set_value('email'); ?>" required></div>
                        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                        <button class="btn btn-brand w-100">Login</button>
                    </form>
                    <p class="text-center text-secondary mt-3 mb-0">Belum punya akun? <a href="<?= site_url('auth/register'); ?>">Register</a></p>
                    <div class="alert alert-warning small mt-3 mb-0">Admin demo: admin@umkm.test / admin123</div>
                </div>
            </div>
        </div>
    </div>
</section>
