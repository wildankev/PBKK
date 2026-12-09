<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Category Management</h3>
        <p class="text-muted small mb-0">Kelola kategori produk ShopEase.</p>
    </div>
    <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-emerald">
        <i class="bi bi-plus-lg me-1"></i> Add Category
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Category Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th width="150" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kategori.</td></tr>
                    <?php else: ?>
                        <?php foreach ($categories as $i => $c): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($c['name']) ?></td>
                                <td><code><?= esc($c['slug']) ?></code></td>
                                <td class="text-muted small"><?= esc($c['description']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/categories/edit/' . $c['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('admin/categories/delete/' . $c['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kategori ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
