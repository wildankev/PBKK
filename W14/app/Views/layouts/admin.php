<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin - TIKETIN') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; width: 240px; background: linear-gradient(180deg, #312e81 0%, #1e1b4b 100%); color: #fff; flex-shrink: 0; }
        .sidebar .brand { font-size: 1.2rem; font-weight: 800; letter-spacing: .06rem; padding: 1.25rem 1rem; border-bottom: 1px solid rgba(255,255,255,.15); }
        .sidebar .nav-link { color: rgba(255,255,255,.8); padding: .75rem 1.25rem; display: flex; align-items: center; gap: .6rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.14); font-weight: 600; }
        .topbar { height: 64px; background: #fff; border-bottom: 1px solid #e2e8f0; }
        .btn-indigo { background-color: #4338ca; color: #fff; border: none; }
        .btn-indigo:hover { background-color: #3730a3; color: #fff; }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar d-flex flex-column">
        <div class="brand text-center"><i class="bi bi-ticket-perforated-fill me-2"></i>TIKETIN</div>
        <nav class="nav flex-column mt-3 flex-grow-1">
            <?php $role = (string) session()->get('role'); ?>
            <?php if ($role === 'admin'): ?>
                <a class="nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin') ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a class="nav-link <?= ($active_menu ?? '') === 'events' ? 'active' : '' ?>" href="<?= base_url('admin/events') ?>">
                    <i class="bi bi-calendar-event"></i> Kelola Acara
                </a>
                <a class="nav-link <?= ($active_menu ?? '') === 'bookings' ? 'active' : '' ?>" href="<?= base_url('admin/bookings') ?>">
                    <i class="bi bi-receipt"></i> Pemesanan
                </a>
            <?php endif; ?>
            <a class="nav-link <?= ($active_menu ?? '') === 'validate' ? 'active' : '' ?>" href="<?= base_url('officer/validate') ?>">
                <i class="bi bi-qr-code-scan"></i> Validasi Tiket
            </a>
            <hr class="mx-3 border-light opacity-25">
            <a class="nav-link" href="<?= base_url('/') ?>"><i class="bi bi-globe"></i> Lihat Katalog</a>
            <a class="nav-link text-warning" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="topbar d-flex align-items-center justify-content-between px-4">
            <span class="text-muted small fw-semibold">TIKETIN Management Console</span>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary text-uppercase"><?= esc($role) ?></span>
                <span class="small fw-semibold"><?= esc(session()->get('name')) ?></span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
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
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
