<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><?= $product ? 'Edit Product' : 'Add Product' ?></h3>
    <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card border-0 shadow-sm" style="max-width: 700px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Product Name</label>
                <input type="text" name="name" class="form-control" value="<?= esc(old('name', $product['name'] ?? '')) ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Category</label>
                    <input type="text" name="category" class="form-control" value="<?= esc(old('category', $product['category'] ?? 'VAS KERAMIK')) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <?php $st = old('status', $product['status'] ?? 'Active'); ?>
                    <select name="status" class="form-select" required>
                        <option value="Active" <?= $st === 'Active' ? 'selected' : '' ?>>Active</option>
                        <option value="Inactive" <?= $st === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Price (Rp)</label>
                    <input type="number" name="price" class="form-control" min="1" value="<?= esc(old('price', $product['price'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stock</label>
                    <input type="number" name="stock" class="form-control" min="0" value="<?= esc(old('stock', $product['stock'] ?? '10')) ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Product Photo</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-dark px-4">Save Product</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
