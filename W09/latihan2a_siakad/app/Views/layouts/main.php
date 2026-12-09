<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIAKAD ITS') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; width: 245px; background: linear-gradient(180deg, #1d4ed8 10%, #1e3a8a 100%); color: #fff; flex-shrink: 0; }
        .sidebar .brand { font-size: 1.15rem; font-weight: 800; letter-spacing: .05rem; padding: 1.25rem 1rem; border-bottom: 1px solid rgba(255,255,255,.15); }
        .sidebar .nav-link { color: rgba(255,255,255,.85); padding: .7rem 1.25rem; font-size: .92rem; display: flex; align-items: center; gap: .6rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background-color: rgba(255,255,255,.14); font-weight: 600; }
        .topbar { height: 64px; background: #fff; box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.1); }
        .card-stat { border-left: 4px solid; }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar d-flex flex-column">
        <div class="brand text-center">
            <i class="bi bi-mortarboard-fill me-2"></i>SIAKAD ITS
        </div>
        <nav class="nav flex-column mt-3 flex-grow-1">
            <a class="nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link <?= ($active_menu ?? '') === 'mahasiswa' ? 'active' : '' ?>" href="<?= base_url('mahasiswa') ?>">
                <i class="bi bi-people"></i> Mahasiswa
            </a>
            <a class="nav-link <?= ($active_menu ?? '') === 'dosen' ? 'active' : '' ?>" href="<?= base_url('dosen') ?>">
                <i class="bi bi-person-badge"></i> Dosen
            </a>
            <a class="nav-link <?= ($active_menu ?? '') === 'matakuliah' ? 'active' : '' ?>" href="<?= base_url('matakuliah') ?>">
                <i class="bi bi-book"></i> Mata Kuliah
            </a>
            <a class="nav-link <?= ($active_menu ?? '') === 'krs' ? 'active' : '' ?>" href="<?= base_url('krs') ?>">
                <i class="bi bi-journal-check"></i> KRS
            </a>
            <a class="nav-link <?= ($active_menu ?? '') === 'nilai' ? 'active' : '' ?>" href="<?= base_url('nilai') ?>">
                <i class="bi bi-award"></i> Nilai
            </a>
            <a class="nav-link <?= ($active_menu ?? '') === 'transkrip' ? 'active' : '' ?>" href="<?= base_url('transkrip') ?>">
                <i class="bi bi-file-earmark-text"></i> Transkrip Nilai
            </a>
            <hr class="mx-3 border-light opacity-25">
            <a class="nav-link text-warning" href="<?= base_url('logout') ?>">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="topbar d-flex align-items-center justify-content-between px-4">
            <span class="text-muted small fw-semibold">Sistem Informasi Akademik Mahasiswa</span>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-5 text-primary"></i>
                <span class="small fw-semibold text-dark">
                    <?= esc(session()->get('nama_lengkap') ?? 'Administrator SIAKAD') ?> [<?= esc(session()->get('username') ?? 'admin') ?>]
                </span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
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
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
