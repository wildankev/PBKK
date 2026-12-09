<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Contact Us - ShopEase') ?></title>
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
        <span class="badge bg-success-subtle text-success mb-2 align-self-start px-3 py-2">CONTACT US</span>
        <h1 class="fw-bold mb-3">Get in Touch</h1>
        <p class="text-muted mb-4">
            Memiliki pertanyaan mengenai katalog produk atau layanan ShopEase? Tim dukungan kami siap membantu Anda setiap hari.
        </p>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-4 rounded h-100" style="background-color: #f4f7f5;">
                    <div class="text-success fs-4 mb-2"><i class="bi bi-envelope-fill"></i></div>
                    <h6 class="fw-bold mb-1">Email</h6>
                    <p class="text-muted small mb-0">support@shopease.example</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 rounded h-100" style="background-color: #f4f7f5;">
                    <div class="text-success fs-4 mb-2"><i class="bi bi-headset"></i></div>
                    <h6 class="fw-bold mb-1">Customer Support</h6>
                    <p class="text-muted small mb-0">Senin - Jumat, 08:00 - 17:00 WIB</p>
                </div>
            </div>
        </div>

        <div>
            <a href="<?= base_url('/') ?>" class="btn btn-success px-4 py-2" style="background-color: #14532d; border-color: #14532d;">
                Back to Homepage
            </a>
        </div>
    </div>
</div>
</body>
</html>
