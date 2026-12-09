<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Register - TIKETIN') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #312e81 0%, #4338ca 100%); display: flex; align-items: center; justify-content: center; }
        .reg-card { width: 100%; max-width: 440px; border: none; border-radius: 1rem; box-shadow: 0 1rem 3rem rgba(0,0,0,.25); }
    </style>
</head>
<body>
<div class="card reg-card p-4 bg-white">
    <div class="card-body">
        <h4 class="fw-bold text-center mb-1">Daftar Akun TIKETIN</h4>
        <p class="text-muted small text-center mb-4">Buat akun customer untuk memesan tiket acara</p>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('register') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="<?= esc(old('name')) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" minlength="6" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" style="background-color:#4338ca; border-color:#4338ca;">Daftar</button>
        </form>
        <div class="text-center mt-3 small">
            Sudah punya akun? <a href="<?= base_url('login') ?>">Login</a>
        </div>
    </div>
</div>
</body>
</html>
