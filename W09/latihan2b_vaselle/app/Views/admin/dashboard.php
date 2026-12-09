<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-4">Admin Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted fw-bold text-uppercase mb-1">Total Products</div>
            <div class="h2 fw-bold mb-0"><?= esc($total_products) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted fw-bold text-uppercase mb-1">Total Orders</div>
            <div class="h2 fw-bold mb-0"><?= esc($total_orders) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted fw-bold text-uppercase mb-1">Customers</div>
            <div class="h2 fw-bold mb-0"><?= esc($total_customers) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted fw-bold text-uppercase mb-1">Revenue</div>
            <div class="h4 fw-bold mb-0 text-success">Rp <?= number_format((int) $revenue, 0, ',', '.') ?></div>
            <div class="text-muted" style="font-size: .72rem;">Dari pesanan berstatus Selesai</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <h5 class="fw-bold mb-3">Store Management</h5>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/products') ?>" class="btn btn-dark"><i class="bi bi-box-seam me-1"></i> Manage Products</a>
        <a href="<?= base_url('admin/orders') ?>" class="btn btn-outline-dark"><i class="bi bi-receipt me-1"></i> Manage Orders</a>
    </div>
</div>
<?= $this->endSection() ?>
