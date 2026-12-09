<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'TIKETIN') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; color: #0f172a; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-tk { background: #ffffff; border-bottom: 1px solid #e2e8f0; }
        .brand-tk { font-weight: 800; font-size: 1.35rem; color: #4338ca; text-decoration: none; letter-spacing: .04rem; }
        .btn-indigo { background-color: #4338ca; color: #fff; border: none; }
        .btn-indigo:hover { background-color: #3730a3; color: #fff; }
        .card-event { border: 1px solid #e2e8f0; border-radius: 1rem; background: #fff; transition: transform .2s ease; }
        .card-event:hover { transform: translateY(-4px); box-shadow: 0 .75rem 1.5rem rgba(67,56,202,.08); }
        .cat-badge { background: #e0e7ff; color: #3730a3; font-weight: 700; font-size: .72rem; letter-spacing: .04rem; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-tk py-3 sticky-top">
    <div class="container">
        <a class="brand-tk" href="<?= base_url('/') ?>"><i class="bi bi-ticket-perforated-fill me-2"></i>TIKETIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#tkNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="tkNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link fw-semibold" href="<?= base_url('/') ?>">Events</a></li>
                <?php if (session()->get('logged_in')): ?>
                    <?php $role = (string) session()->get('role'); ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('my-bookings') ?>">My Bookings</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('my-tickets') ?>">My E-Tickets</a></li>
                    <?php if (in_array($role, ['admin', 'officer'], true)): ?>
                        <li class="nav-item"><a class="nav-link text-primary fw-semibold" href="<?= base_url('officer/validate') ?>">Check-in Officer</a></li>
                    <?php endif; ?>
                    <?php if ($role === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link text-indigo fw-bold" style="color:#4338ca;" href="<?= base_url('admin') ?>">Admin Dashboard</a></li>
                    <?php endif; ?>
                    <li class="nav-item ms-lg-2"><span class="small text-muted">Hi, <?= esc(session()->get('name')) ?></span></li>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-danger ms-lg-1" href="<?= base_url('logout') ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-dark px-3" href="<?= base_url('login') ?>">Login</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-indigo px-3" href="<?= base_url('register') ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <div class="container mt-3">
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
    </div>

    <?= $this->renderSection('content') ?>
</main>

<footer class="py-4 mt-5 bg-white border-top">
    <div class="container text-center text-muted small">
        TIKETIN - Online Ticket Booking &amp; Management System &copy; 2026
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
