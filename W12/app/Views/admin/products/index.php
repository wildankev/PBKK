<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Product Management</h3>
        <p class="text-muted small mb-0">Kelola katalog produk ShopEase.</p>
    </div>
    <a href="<?= base_url('admin/products/create') ?>" class="btn btn-emerald">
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
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th width="80">Stock</th>
                        <th width="100">Status</th>
                        <th width="150" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data produk.</td></tr>
                    <?php else: ?>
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
                                    <a href="<?= base_url('admin/products/edit/' . $p['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('admin/products/delete/' . $p['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')">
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
