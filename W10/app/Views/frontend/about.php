<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'About Us - ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f7f5;">
<nav class="navbar bg-white border-bottom py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="fw-bold fs-4 text-decoration-none" style="color: #14532d;" href="<?= base_url('/') ?>">ShopEase<span class="text-success">.</span></a>
        <a href="<?= base_url('/') ?>" class="btn btn-outline-success btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to Home</a>
    </div>
</nav>

<div class="container py-5" style="max-width: 820px;">
    <div class="card border-0 shadow-sm p-5" style="border-radius: 1rem;">
        <span class="badge bg-success-subtle text-success mb-2 align-self-start px-3 py-2">ABOUT US</span>
        <h1 class="fw-bold mb-3">Welcome to ShopEase</h1>
        <p class="text-muted lead mb-4">
            ShopEase hadir sebagai platform belanja daring modern yang mengutamakan kesederhanaan, kecepatan akses, dan kurasi produk berkualitas untuk kebutuhan sehari-hari.
        </p>

        <div class="p-4 rounded mb-4" style="background-color: #f4f7f5;">
            <h5 class="fw-bold text-success mb-2"><i class="bi bi-bullseye me-2"></i>Our Purpose</h5>
            <p class="text-muted mb-0">
                Menghubungkan pelanggan dengan beragam produk pilihan lintas kategori Electronics, Fashion, Accessories, serta Home &amp; Living melalui antarmuka web yang bersih dan terstruktur dengan kerangka kerja CodeIgniter 4.
            </p>
        </div>

        <div>
            <a href="<?= base_url('/') ?>#products" class="btn btn-success px-4 py-2" style="background-color: #14532d; border-color: #14532d;">
                Explore ShopEase <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
</body>
</html>
