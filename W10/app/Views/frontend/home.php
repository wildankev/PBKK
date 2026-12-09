<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #ffffff; color: #111827; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-se { background: #ffffff; border-bottom: 1px solid #e5e7eb; }
        .brand-se { font-weight: 800; font-size: 1.4rem; color: #14532d; text-decoration: none; letter-spacing: -.02rem; }
        .brand-dot { color: #16a34a; }
        .hero-se { background: linear-gradient(135deg, #f4f7f5 0%, #e7f3ec 100%); border-bottom: 1px solid #e5e7eb; }
        .pill-tag { display: inline-block; background: #dcfce7; color: #14532d; font-size: .72rem; font-weight: 700; letter-spacing: .08rem; padding: .35rem .85rem; border-radius: 999px; }
        .btn-emerald { background-color: #14532d; color: #fff; border: none; }
        .btn-emerald:hover { background-color: #15803d; color: #fff; }
        .promo-card { background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #fff; border-radius: 1.25rem; }
        .cat-card, .prod-card { border: 1px solid #e5e7eb; border-radius: 1rem; background: #fff; transition: transform .2s ease; }
        .cat-card:hover, .prod-card:hover { transform: translateY(-4px); box-shadow: 0 .75rem 1.5rem rgba(20,83,45,.08); }
        .prod-thumb { height: 180px; background: #f4f7f5; border-radius: .75rem; display: flex; align-items: center; justify-content: center; color: #15803d; }
        .banner-se { background: linear-gradient(135deg, #14532d 0%, #0f3d21 100%); color: #fff; border-radius: 1.25rem; }
        .footer-se { background-color: #0b2e19; color: #d1fae5; }
        .footer-se a { color: #a7f3d0; text-decoration: none; }
        .footer-se a:hover { color: #fff; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-se py-3 sticky-top">
    <div class="container">
        <a class="brand-se" href="<?= base_url('/') ?>">ShopEase<span class="brand-dot">.</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link fw-semibold text-dark" href="<?= base_url('/') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#categories">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('contact') ?>">Contact</a></li>
            </ul>
            <form class="d-flex" role="search" onsubmit="return false;">
                <div class="input-group input-group-sm">
                    <input class="form-control" type="search" placeholder="Search products..." aria-label="Search">
                    <button class="btn btn-emerald" type="button"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
    </div>
</nav>

<section class="hero-se py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="pill-tag mb-3">YOUR EVERYDAY SHOPPING PARTNER</span>
                <h1 class="display-4 fw-bold text-dark mb-3">Shopping made simple and easy.</h1>
                <p class="lead text-muted mb-4">
                    Temukan berbagai produk pilihan mulai dari elektronik, fesyen, aksesori, hingga perlengkapan rumah tangga dengan pengalaman belanja yang cepat, bersih, dan terpercaya.
                </p>
                <div class="d-flex gap-3">
                    <a href="#products" class="btn btn-emerald btn-lg px-4">
                        Explore Products <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="<?= base_url('about') ?>" class="btn btn-outline-success btn-lg px-4">Learn More</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="promo-card p-5 text-center shadow">
                    <div class="small text-uppercase fw-semibold opacity-75 mb-2">LIMITED SEASON OFFER</div>
                    <div class="display-3 fw-bold mb-2">SALE 50%</div>
                    <p class="mb-3 opacity-75">Penawaran spesial untuk kategori Electronics dan Fashion minggu ini.</p>
                    <span class="badge bg-light text-success px-3 py-2 rounded-pill fw-bold">ShopEase Selected Deals</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="categories" class="container py-5">
    <div class="text-center mb-4">
        <span class="pill-tag mb-2">CATEGORIES</span>
        <h2 class="fw-bold">Shop by Category</h2>
    </div>
    <div class="row g-4">
        <?php foreach ($categories as $cat): ?>
            <div class="col-md-3">
                <div class="cat-card p-4 h-100 text-center">
                    <div class="fs-1 text-success mb-3"><i class="bi <?= esc($cat['icon']) ?>"></i></div>
                    <h5 class="fw-bold mb-1"><?= esc($cat['name']) ?></h5>
                    <div class="small text-success fw-semibold mb-2"><?= esc($cat['count']) ?></div>
                    <p class="small text-muted mb-0"><?= esc($cat['desc']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="products" class="py-5" style="background-color: #f4f7f5;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="pill-tag mb-2">CURATED ITEMS</span>
                <h2 class="fw-bold mb-0">Featured Products</h2>
            </div>
            <a href="#products" class="btn btn-outline-success fw-semibold">
                View All Products <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($products as $prod): ?>
                <div class="col-md-3">
                    <div class="prod-card p-3 h-100 d-flex flex-column">
                        <div class="prod-thumb mb-3 position-relative">
                            <i class="bi <?= esc($prod['icon']) ?> display-3"></i>
                            <span class="badge bg-success position-absolute top-0 end-0 m-2"><?= esc($prod['badge']) ?></span>
                        </div>
                        <span class="small text-uppercase fw-bold text-success mb-1"><?= esc($prod['category']) ?></span>
                        <h5 class="fw-bold text-dark mb-2"><?= esc($prod['name']) ?></h5>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark fs-6">Rp <?= number_format((int) $prod['price'], 0, ',', '.') ?></span>
                            <button type="button" class="btn btn-sm btn-emerald">Detail</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="banner-se p-5 text-center shadow-sm">
        <h2 class="fw-bold mb-2">Everything You Need, All in One Place.</h2>
        <p class="opacity-75 mx-auto mb-4" style="max-width: 580px;">
            Nikmati katalog produk pilihan dengan kualitas terjamin dan harga transparan hanya di ShopEase.
        </p>
        <a href="#products" class="btn btn-light text-success fw-bold px-4 py-2">Start Shopping</a>
    </div>
</section>

<footer class="footer-se py-5 mt-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h4 class="fw-bold text-white mb-2">ShopEase.</h4>
                <p class="small opacity-75 mb-0">
                    Your Everyday Shopping Partner. Platform e-commerce modern berbasis CodeIgniter 4 dan arsitektur MVC.
                </p>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold text-white mb-3">Explore</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="<?= base_url('/') ?>">Home</a></li>
                    <li><a href="#categories">Categories</a></li>
                    <li><a href="#products">Products</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-3">Information</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="<?= base_url('about') ?>">About Us</a></li>
                    <li><a href="<?= base_url('contact') ?>">Contact Us</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-success my-4 opacity-50">
        <div class="text-center small opacity-75">
            &copy; 2026 ShopEase. All rights reserved.
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
