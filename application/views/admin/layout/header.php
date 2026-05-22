<?php $user = $this->session->userdata('user'); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($title ?? 'Admin'); ?> | UMKM Mart</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { font-family:'Poppins', sans-serif; }
        .brand-link, .main-sidebar { background:#111827 !important; }
        .btn-warning, .bg-warning { background:#f59e0b !important; border-color:#f59e0b !important; }
        .content-wrapper { background:#f8fafc; }
        .card { border-radius:8px; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
        <li class="nav-item d-none d-sm-inline-block"><a href="<?= site_url(); ?>" class="nav-link">Lihat Toko</a></li>
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item"><span class="nav-link"><?= html_escape($user['name'] ?? 'Admin'); ?></span></li>
        <li class="nav-item"><a href="<?= site_url('auth/logout'); ?>" class="nav-link">Logout</a></li>
    </ul>
</nav>
