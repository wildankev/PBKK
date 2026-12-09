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
        .brand-se { font-weight: 800; font-size: 1.4rem; color: #14532d; text-decoration: none; }
        .brand-dot { color: #16a34a; }
        .hero-se { background: linear-gradient(135deg, #f4f7f5 0%, #e7f3ec 100%); border-bottom: 1px solid #e5e7eb; }
        .pill-tag { display: inline-block; background: #dcfce7; color: #14532d; font-size: .72rem; font-weight: 700; letter-spacing: .08rem; padding: .35rem .85rem; border-radius: 999px; }
        .btn-emerald { background-color: #14532d; color: #fff; border: none; }
        .btn-emerald:hover { background-color: #15803d; color: #fff; }
        .cat-card, .prod-card { border: 1px solid #e5e7eb; border-radius: 1rem; background: #fff; }
        .prod-thumb { height: 170px; background: #f4f7f5; border-radius: .75rem; display: flex; align-items: center; justify-content: center; color: #15803d; }
        .footer-se { background-color: #0b2e19; color: #d1fae5; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-se py-3 sticky-top">
    <div class="container">
        <a class="brand-se" href="<?= base_url('/') ?>">ShopEase<span class="brand-dot">.</span></a>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link fw-semibold text-dark" href="<?= base_url('/') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#categories">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('contact') ?>">Contact</a></li>
            </ul>
            <a href="<?= base_url('products') ?>" class="btn btn-emerald btn-sm px-3">
                <i class="bi bi-box-seam me-1"></i> Manage Products
            </a>
        </div>
    </div>
</nav>

<section class="hero-se py-5">
    <div class="container py-3 text-center">
        <span class="pill-tag mb-2">MODEL-DRIVEN CATALOG (DATABASE)</span>
        <h1 class="display-5 fw-bold text-dark mb-2">ShopEase Dynamic Catalog</h1>
        <p class="text-muted mx-auto mb-3" style="max-width: 600px;">
            Seluruh daftar kategori dan produk di bawah ini dimuat secara dinamis dari basis data MySQL menggunakan CodeIgniter 4 Model (`CategoryModel` &amp; `ProductModel`).
        </p>
        <a href="<?= base_url('products') ?>" class="btn btn-emerald px-4">Kelola Data Produk</a>
    </div>
</section>

<section id="categories" class="container py-5">
    <h3 class="fw-bold mb-4">Categories from Database</h3>
    <div class="row g-3">
        <?php foreach ($categories as $cat): ?>
            <div class="col-md-3">
                <div class="cat-card p-3 h-100">
                    <div class="small text-success fw-bold text-uppercase mb-1"><?= esc($cat['slug']) ?></div>
                    <h5 class="fw-bold mb-1"><?= esc($cat['name']) ?></h5>
                    <p class="small text-muted mb-0"><?= esc($cat['description']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="products" class="py-5" style="background-color: #f4f7f5;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Products from Database</h3>
            <span class="badge bg-success fs-6"><?= count($products) ?> Active Products</span>
        </div>
        <div class="row g-4">
            <?php foreach ($products as $prod): ?>
                <div class="col-md-4">
                    <div class="prod-card p-3 h-100 d-flex flex-column">
                        <div class="prod-thumb mb-3">
                            <i class="bi bi-box2-heart display-4"></i>
                        </div>
                        <span class="small text-uppercase fw-bold text-success mb-1"><?= esc($prod['category_name']) ?></span>
                        <h5 class="fw-bold text-dark mb-1"><?= esc($prod['name']) ?></h5>
                        <p class="small text-muted flex-grow-1"><?= esc($prod['description']) ?></p>
                        <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">Rp <?= number_format((int) $prod['price'], 0, ',', '.') ?></span>
                            <span class="small text-muted">Stock: <?= esc($prod['stock']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<footer class="footer-se py-4">
    <div class="container text-center small opacity-75">
        &copy; 2026 ShopEase - CodeIgniter 4 Model Implementation.
    </div>
</footer>
</body>
</html>
