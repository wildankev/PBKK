<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Product Management - ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f7f5;">
<nav class="navbar bg-white border-bottom py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="fw-bold fs-4 text-decoration-none" style="color: #14532d;" href="<?= base_url('/') ?>">ShopEase<span class="text-success">.</span></a>
        <div class="d-flex gap-2">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary btn-sm">Back to Store</a>
            <a href="<?= base_url('products/create') ?>" class="btn btn-success btn-sm" style="background-color: #14532d; border-color: #14532d;">
                <i class="bi bi-plus-lg me-1"></i> Add Product
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Product Management</h3>
            <p class="text-muted small mb-0">Data produk diambil dari relasi tabel `products` dan `categories` melalui `ProductModel::getWithCategory()`.</p>
        </div>
        <a href="<?= base_url('products/create') ?>" class="btn btn-success" style="background-color: #14532d; border-color: #14532d;">
            <i class="bi bi-plus-lg me-1"></i> Add Product
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th width="80">Stock</th>
                            <th width="100">Status</th>
                            <th width="150" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $i => $p): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($p['name']) ?></div>
                                    <div class="small text-muted"><?= esc($p['description']) ?></div>
                                </td>
                                <td><span class="badge bg-success-subtle text-success"><?= esc($p['category_name']) ?></span></td>
                                <td class="fw-semibold">Rp <?= number_format((int) $p['price'], 0, ',', '.') ?></td>
                                <td><?= esc($p['stock']) ?></td>
                                <td>
                                    <span class="badge <?= $p['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= esc(ucfirst($p['status'])) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('products/edit/' . $p['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('products/delete/' . $p['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
