<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Contact Us - ShopEase') ?></title>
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
        <h1 class="fw-bold mb-3">Contact Us</h1>
        <p class="text-muted mb-0">Email: support@shopease.example | Customer Support: Senin - Jumat, 08:00 - 17:00 WIB</p>
    </div>
</div>
</body>
</html>
