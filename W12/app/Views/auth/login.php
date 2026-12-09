<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Login - ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background-color: #f4f7f5; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-card { width: 100%; max-width: 420px; border: 1px solid #e5e7eb; border-radius: 1rem; box-shadow: 0 1rem 2.5rem rgba(20,83,45,.08); }
        .brand-se { font-weight: 800; font-size: 1.75rem; color: #14532d; }
        .btn-emerald { background-color: #14532d; color: #fff; border: none; }
        .btn-emerald:hover { background-color: #15803d; color: #fff; }
    </style>
</head>
<body>
<div class="card login-card bg-white p-4">
    <div class="card-body">
        <div class="text-center mb-4">
            <div class="brand-se mb-1">ShopEase<span class="text-success">.</span></div>
            <p class="text-muted small mb-0">Admin panel sign in</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Username or Email</label>
                <input type="text" name="identifier" class="form-control" value="<?= esc(old('identifier')) ?>" placeholder="admin atau admin@shopease.example" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-emerald w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </button>
        </form>

        <div class="text-center mt-3 small">
            <a href="<?= base_url('/') ?>" class="text-success text-decoration-none fw-semibold">Back to ShopEase homepage</a>
        </div>
        <hr>
        <div class="text-center text-muted" style="font-size: .75rem;">
            Default: <code>admin</code> / <code>admin123</code>
        </div>
    </div>
</div>
</body>
</html>
