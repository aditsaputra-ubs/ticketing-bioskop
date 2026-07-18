<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'CinemaTix') ?> - CinemaTix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">CinemaTix</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Jadwal Film</a></li>

                <?php if (session()->get('role') === 'customer'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/pelanggan') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/pelanggan/booking') ?>">Riwayat Booking</a></li>
                <?php endif; ?>

                <?php if (session()->get('role') === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/admin') ?>">Dashboard Admin</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kelola Data</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= base_url('/admin/kategori') ?>">Kategori Film</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/admin/film') ?>">Film</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/admin/theater') ?>">Theater</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/admin/jadwal') ?>">Jadwal Tayang</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/admin/booking') ?>">Booking</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/admin/pembayaran') ?>">Pembayaran</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/admin/user') ?>">User</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/admin/laporan') ?>">Laporan</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if (session()->get('user_id')): ?>
                    <span class="text-white-50 small d-none d-md-inline">
                        Halo, <?= esc(session()->get('user_name')) ?>
                    </span>
                    <a class="btn btn-outline-light btn-sm" href="<?= base_url('/logout') ?>">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-light btn-sm" href="<?= base_url('/login') ?>">Login</a>
                    <a class="btn btn-warning btn-sm" href="<?= base_url('/register') ?>">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        <?php if ($message = session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= esc($message) ?>
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($message = session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= esc($message) ?>
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
