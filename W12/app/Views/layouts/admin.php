<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin - ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-admin { background-color: #ffffff; border-bottom: 1px solid #e5e7eb; }
        .brand-se { font-weight: 800; font-size: 1.35rem; color: #14532d; text-decoration: none; }
        .brand-dot { color: #16a34a; }
        .nav-link.active-se { color: #14532d !important; font-weight: 700; border-bottom: 2px solid #16a34a; }
        .btn-emerald { background-color: #14532d; color: #fff; border: none; }
        .btn-emerald:hover { background-color: #15803d; color: #fff; }
        .card-stat { border-left: 4px solid; border-radius: .75rem; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-admin py-2 sticky-top shadow-sm">
    <div class="container">
        <a class="brand-se me-4" href="<?= base_url('admin') ?>">ShopEase<span class="brand-dot">.</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active-se' : '' ?>" href="<?= base_url('admin') ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($active_menu ?? '') === 'categories' ? 'active-se' : '' ?>" href="<?= base_url('admin/categories') ?>">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($active_menu ?? '') === 'products' ? 'active-se' : '' ?>" href="<?= base_url('admin/products') ?>">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($active_menu ?? '') === 'employees' ? 'active-se' : '' ?>" href="<?= base_url('admin/employees') ?>">Employees</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-success">Storefront</a>
                <span class="small text-muted fw-semibold">Hi, <?= esc(session()->get('name') ?? 'ShopEase Administrator') ?></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-danger">Logout</a>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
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

    <?= $this->renderSection('content') ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
