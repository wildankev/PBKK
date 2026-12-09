<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Form Product - ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f7f5;">
<nav class="navbar bg-white border-bottom py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="fw-bold fs-4 text-decoration-none" style="color: #14532d;" href="<?= base_url('/') ?>">ShopEase<span class="text-success">.</span></a>
        <a href="<?= base_url('products') ?>" class="btn btn-outline-secondary btn-sm">Back to Products</a>
    </div>
</nav>

<div class="container py-5" style="max-width: 720px;">
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm p-4">
        <h4 class="fw-bold mb-4"><?= $product ? 'Edit Product' : 'Add New Product' ?></h4>
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Category</label>
                <?php $selCat = (string) old('category_id', $product['category_id'] ?? ''); ?>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $selCat === (string) $cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Product Name</label>
                <input type="text" name="name" class="form-control" value="<?= esc(old('name', $product['name'] ?? '')) ?>" required>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Price (Rp)</label>
                    <input type="number" name="price" class="form-control" min="1" value="<?= esc(old('price', $product['price'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Stock</label>
                    <input type="number" name="stock" class="form-control" min="0" value="<?= esc(old('stock', $product['stock'] ?? '10')) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <?php $st = old('status', $product['status'] ?? 'active'); ?>
                    <select name="status" class="form-select" required>
                        <option value="active" <?= $st === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $st === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success px-4" style="background-color: #14532d; border-color: #14532d;">Save Product</button>
                <a href="<?= base_url('products') ?>" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
