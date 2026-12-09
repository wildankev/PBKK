<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><?= $category ? 'Edit Category' : 'Add New Category' ?></h3>
    <a href="<?= base_url('admin/categories') ?>" class="btn btn-outline-secondary">Back to Categories</a>
</div>

<div class="card border-0 shadow-sm" style="max-width: 680px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name *</label>
                <input type="text" name="name" class="form-control" value="<?= esc(old('name', $category['name'] ?? '')) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Slug (Opsional, otomatis dari nama jika kosong)</label>
                <input type="text" name="slug" class="form-control" value="<?= esc(old('slug', $category['slug'] ?? '')) ?>">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-emerald px-4">Save Category</button>
                <a href="<?= base_url('admin/categories') ?>" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
