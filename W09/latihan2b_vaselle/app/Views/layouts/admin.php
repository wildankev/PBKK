<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin - Vaselle') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #faf8f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; width: 240px; background: #1f2937; color: #fff; flex-shrink: 0; }
        .sidebar .brand { font-size: 1rem; letter-spacing: .3rem; font-weight: 700; padding: 1.25rem 1rem; border-bottom: 1px solid rgba(255,255,255,.12); }
        .sidebar .nav-link { color: rgba(255,255,255,.8); padding: .75rem 1.25rem; display: flex; align-items: center; gap: .6rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(176,141,87,.25); font-weight: 600; }
        .topbar { height: 64px; background: #fff; border-bottom: 1px solid #ece7df; }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar d-flex flex-column">
        <div class="brand text-center">V A S E L L E</div>
        <nav class="nav flex-column mt-3 flex-grow-1">
            <a class="nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin') ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link <?= ($active_menu ?? '') === 'products' ? 'active' : '' ?>" href="<?= base_url('admin/products') ?>">
                <i class="bi bi-box-seam"></i> Manage Products
            </a>
            <a class="nav-link <?= ($active_menu ?? '') === 'orders' ? 'active' : '' ?>" href="<?= base_url('admin/orders') ?>">
                <i class="bi bi-receipt"></i> Manage Orders
            </a>
            <hr class="mx-3 border-secondary">
            <a class="nav-link" href="<?= base_url('/') ?>">
                <i class="bi bi-shop"></i> View Storefront
            </a>
            <a class="nav-link text-warning" href="<?= base_url('logout') ?>">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="topbar d-flex align-items-center justify-content-between px-4">
            <span class="text-muted small fw-semibold">Vaselle Store Administration</span>
            <span class="small fw-semibold text-dark"><?= esc(session()->get('name')) ?></span>
        </header>

        <main class="p-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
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

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
