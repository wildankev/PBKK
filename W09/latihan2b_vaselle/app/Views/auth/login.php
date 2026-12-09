<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login - Vaselle') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background-color: #faf8f5; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 420px; border: 1px solid #ece7df; border-radius: 1rem; box-shadow: 0 1rem 2.5rem rgba(31,41,55,.08); }
        .brand { letter-spacing: .4rem; font-weight: 700; color: #1f2937; }
    </style>
</head>
<body>
<div class="card login-card p-4 bg-white">
    <div class="card-body">
        <div class="text-center mb-4">
            <h4 class="brand mb-1">V A S E L L E</h4>
            <p class="text-muted small mb-0">Welcome back to Vaselle.</p>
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
                <label class="form-label small fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" placeholder="email@vaselle.com" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">Login</button>
        </form>

        <div class="text-center mt-3 small">
            Belum punya akun? <a href="<?= base_url('register') ?>" class="text-decoration-none fw-semibold">Register</a><br>
            <a href="<?= base_url('/') ?>" class="text-muted text-decoration-none d-inline-block mt-2">Back to Store</a>
        </div>

        <hr>
        <div class="text-muted" style="font-size: .75rem;">
            <div><strong>Admin:</strong> admin@vaselle.com / admin123</div>
            <div><strong>Customer:</strong> customer@vaselle.com / customer123</div>
        </div>
    </div>
</div>
</body>
</html>
