<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'About Us - ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f7f5;">
<nav class="navbar bg-white border-bottom py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="fw-bold fs-4 text-decoration-none" style="color: #14532d;" href="<?= base_url('/') ?>">ShopEase<span class="text-success">.</span></a>
        <a href="<?= base_url('/') ?>" class="btn btn-outline-success btn-sm">Back to Home</a>
    </div>
</nav>
<div class="container py-5" style="max-width: 820px;">
    <div class="card border-0 shadow-sm p-5">
        <h1 class="fw-bold mb-3">About ShopEase</h1>
        <p class="text-muted">Platform manajemen toko daring ShopEase dengan CRUD terintegrasi dan autentikasi admin menggunakan CodeIgniter 4.</p>
    </div>
</div>
</body>
</html>
