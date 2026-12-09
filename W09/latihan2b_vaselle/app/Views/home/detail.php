<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i> Back to Collection
    </a>

    <div class="card border-0 shadow-sm p-4" style="border-radius: 1rem;">
        <div class="row g-4 align-items-center">
            <div class="col-md-5">
                <div class="rounded d-flex align-items-center justify-content-center overflow-hidden" style="height: 360px; background: #f3efe8;">
                    <?php if (! empty($product['image']) && is_file(FCPATH . 'uploads/products/' . $product['image'])): ?>
                        <img src="<?= base_url('uploads/products/' . $product['image']) ?>" alt="<?= esc($product['name']) ?>" class="w-100 h-100" style="object-fit: cover;">
                    <?php else: ?>
                        <div class="text-center text-muted">
                            <i class="bi bi-flower2 display-1" style="color: #b08d57;"></i>
                            <div class="small mt-2"><?= esc($product['category']) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-7">
                <span class="cat-pill"><?= esc($product['category']) ?></span>
                <h2 class="fw-bold text-dark mt-1 mb-2"><?= esc($product['name']) ?></h2>
                <h4 class="fw-bold mb-3" style="color: #b08d57;">Rp <?= number_format((int) $product['price'], 0, ',', '.') ?></h4>
                <p class="text-muted mb-4"><?= esc($product['description']) ?></p>

                <div class="mb-4">
                    <span class="fw-semibold">Availability:</span>
                    <?php if ((int) $product['stock'] > 0 && $product['status'] === 'Active'): ?>
                        <span class="badge bg-success ms-1">In Stock (<?= esc($product['stock']) ?> available)</span>
                    <?php else: ?>
                        <span class="badge bg-danger ms-1">Out of Stock</span>
                    <?php endif; ?>
                </div>

                <?php if ((int) $product['stock'] > 0 && $product['status'] === 'Active'): ?>
                    <form action="<?= base_url('cart/add/' . $product['id']) ?>" method="post" class="d-flex align-items-end gap-3">
                        <?= csrf_field() ?>
                        <div>
                            <label class="form-label small fw-semibold">Quantity</label>
                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?= esc($product['stock']) ?>" style="width: 100px;">
                        </div>
                        <button type="submit" class="btn btn-gold px-4 py-2">
                            <i class="bi bi-bag-plus me-1"></i> Add to Cart
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
