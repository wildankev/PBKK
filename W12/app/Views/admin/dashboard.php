<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Admin Dashboard - ShopEase</h3>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm card-stat p-3" style="border-left-color: #14532d !important;">
            <div class="card-body">
                <div class="small text-uppercase fw-bold text-success mb-1">Product Categories</div>
                <div class="h2 fw-bold mb-3"><?= esc($total_categories) ?></div>
                <a href="<?= base_url('admin/categories') ?>" class="btn btn-sm btn-outline-success">Manage Categories</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm card-stat p-3" style="border-left-color: #0284c7 !important;">
            <div class="card-body">
                <div class="small text-uppercase fw-bold text-info mb-1">Products</div>
                <div class="h2 fw-bold mb-3"><?= esc($total_products) ?></div>
                <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-outline-info text-dark">Manage Products</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm card-stat p-3" style="border-left-color: #d97706 !important;">
            <div class="card-body">
                <div class="small text-uppercase fw-bold text-warning mb-1">Employees</div>
                <div class="h2 fw-bold mb-3"><?= esc($total_employees) ?></div>
                <a href="<?= base_url('admin/employees') ?>" class="btn btn-sm btn-outline-warning text-dark">Manage Employees</a>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <h5 class="fw-bold text-dark mb-2">W12 - CRUD and Model Implementation</h5>
    <p class="text-muted mb-0">
        Panel administrasi ShopEase terintegrasi penuh dengan basis data MySQL (`db_shopease_crud`) dan dilindungi oleh session-based authentication (`AuthFilter`). Gunakan menu di atas untuk mengelola data Categories, Products, dan Employees.
    </p>
</div>
<?= $this->endSection() ?>
