<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Vaselle - Objects of Elegance') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #faf8f5; color: #1f2937; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .vaselle-brand { letter-spacing: .35rem; font-weight: 700; color: #1f2937; text-decoration: none; }
        .navbar-vaselle { background-color: #ffffff; border-bottom: 1px solid #ece7df; }
        .btn-gold { background-color: #1f2937; color: #fff; border: 1px solid #1f2937; }
        .btn-gold:hover { background-color: #b08d57; border-color: #b08d57; color: #fff; }
        .card-product { border: 1px solid #ece7df; border-radius: .75rem; background: #fff; transition: transform .2s ease; }
        .card-product:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1.5rem rgba(31,41,55,.07); }
        .cat-pill { font-size: .7rem; letter-spacing: .1rem; color: #b08d57; font-weight: 700; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-vaselle py-3">
    <div class="container">
        <a class="navbar-brand vaselle-brand fs-5" href="<?= base_url('/') ?>">V A S E L L E</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#storeNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="storeNav">
            <?php
                $cart      = session()->get('cart') ?? [];
                $cartCount = 0;
                foreach ($cart as $c) {
                    $cartCount += (int) $c['quantity'];
                }
            ?>
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>#collection">Collection</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('cart') ?>">Cart (<?= $cartCount ?>)</a></li>
                <?php if (session()->get('logged_in')): ?>
                    <?php if (session()->get('role') === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link fw-semibold text-primary" href="<?= base_url('admin') ?>">Dashboard</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('orders') ?>">My Orders</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><span class="nav-link text-muted small">Hi, <?= esc(session()->get('name')) ?></span></li>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-dark px-3" href="<?= base_url('logout') ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-dark px-3" href="<?= base_url('login') ?>">Login</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-gold px-3" href="<?= base_url('register') ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <div class="container mt-3">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <?= $this->renderSection('content') ?>
</main>

<footer class="py-4 mt-5 border-top bg-white">
    <div class="container text-center text-muted small">
        V A S E L L E - Objects of Elegance &copy; 2026
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
