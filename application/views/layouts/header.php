<?php $user = $this->session->userdata('user'); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Toko UMKM online untuk produk lokal berkualitas.">
    <title><?= html_escape($title ?? 'Toko UMKM'); ?> | Toko UMKM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --brand:#f59e0b; --brand-dark:#ea580c; --ink:#1f2937; --muted:#6b7280; --soft:#f8fafc; }
        * { letter-spacing: 0; }
        body { font-family:'Poppins', sans-serif; color:var(--ink); background:#fffaf3; }
        .navbar { background:rgba(255,255,255,.92); backdrop-filter: blur(12px); box-shadow:0 10px 30px rgba(31,41,55,.06); }
        .brand-mark { width:38px; height:38px; display:inline-grid; place-items:center; border-radius:8px; color:#fff; background:linear-gradient(135deg,var(--brand),var(--brand-dark)); }
        .btn-brand { background:var(--brand-dark); color:#fff; border:0; }
        .btn-brand:hover { background:#c2410c; color:#fff; }
        .btn-outline-brand { border-color:var(--brand-dark); color:var(--brand-dark); }
        .btn-outline-brand:hover { background:var(--brand-dark); color:#fff; }
        .hero { min-height:76vh; display:flex; align-items:center; padding:110px 0 64px; background:linear-gradient(135deg,#fff7ed 0%,#ffffff 58%,#fef3c7 100%); }
        .hero-photo { min-height:430px; border-radius:8px; background:url('https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80') center/cover; box-shadow:0 28px 80px rgba(234,88,12,.18); }
        .section-pad { padding:72px 0; }
        .product-card { border:0; border-radius:8px; box-shadow:0 16px 45px rgba(31,41,55,.08); overflow:hidden; transition:.2s ease; height:100%; }
        .product-card:hover { transform:translateY(-5px); box-shadow:0 18px 54px rgba(234,88,12,.16); }
        .product-card img { height:220px; object-fit:cover; }
        .price { color:var(--brand-dark); font-weight:800; }
        .badge-soft { background:#ffedd5; color:#9a3412; }
        .form-control:focus, .form-select:focus { border-color:#fb923c; box-shadow:0 0 0 .2rem rgba(251,146,60,.18); }
        .footer { background:#111827; color:#e5e7eb; }
        .footer a { color:#fed7aa; text-decoration:none; }
        .page-title { padding:112px 0 36px; background:linear-gradient(135deg,#fff7ed,#ffffff); }
        .summary-box { border-radius:8px; border:1px solid #fed7aa; background:#fff; box-shadow:0 14px 40px rgba(31,41,55,.07); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= site_url(); ?>">
            <span class="brand-mark"><i class="fa-solid fa-store"></i></span> UMKM Mart
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?= site_url(); ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('product'); ?>">Katalog</a></li>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?= site_url('cart'); ?>">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <?php if (!empty($cart_count)): ?><span class="badge rounded-pill text-bg-warning"><?= (int) $cart_count; ?></span><?php endif; ?>
                    </a>
                </li>
                <?php if ($user): ?>
                    <?php if ($user['role'] === 'admin'): ?><li class="nav-item"><a class="nav-link" href="<?= site_url('admin'); ?>">Admin</a></li><?php endif; ?>
                    <li class="nav-item"><a class="btn btn-outline-brand btn-sm" href="<?= site_url('auth/logout'); ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('auth/login'); ?>">Login</a></li>
                    <li class="nav-item"><a class="btn btn-brand btn-sm" href="<?= site_url('auth/register'); ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
