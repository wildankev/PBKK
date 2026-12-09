<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login - TIKETIN') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #312e81 0%, #4338ca 100%); display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 440px; border: none; border-radius: 1rem; box-shadow: 0 1rem 3rem rgba(0,0,0,.25); }
    </style>
</head>
<body>
<div class="card login-card p-4 bg-white">
    <div class="card-body">
        <div class="text-center mb-4">
            <div class="text-primary fs-1 mb-2"><i class="bi bi-ticket-perforated-fill"></i></div>
            <h4 class="fw-bold mb-1">TIKETIN</h4>
            <p class="text-muted small mb-0">Masuk untuk memesan atau mengelola tiket</p>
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
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" style="background-color:#4338ca; border-color:#4338ca;">Login</button>
        </form>

        <div class="text-center mt-3 small">
            Belum punya akun? <a href="<?= base_url('register') ?>">Register</a> | <a href="<?= base_url('/') ?>">Kembali ke Katalog</a>
        </div>
        <hr>
        <div class="text-muted" style="font-size: .74rem;">
            <div><strong>Admin:</strong> admin@ticketin.id / admin123</div>
            <div><strong>Officer:</strong> officer@ticketin.id / admin123</div>
            <div><strong>Customer:</strong> customer@ticketin.id / customer123</div>
        </div>
    </div>
</div>
</body>
</html>
