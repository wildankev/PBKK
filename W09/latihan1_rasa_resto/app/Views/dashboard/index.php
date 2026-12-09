<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Dashboard</h3>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold text-primary mb-2">Selamat datang di Rasa Resto Management System!</h5>
        <p class="text-muted mb-3">Kelola daftar menu makanan, minuman, dan dessert restoran secara terstruktur menggunakan CodeIgniter 4 dan arsitektur MVC.</p>
        <a href="<?= base_url('menu') ?>" class="btn btn-primary">
            <i class="bi bi-card-list me-1"></i> Lihat Daftar Menu
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 card-stat" style="border-left-color: #4e73df !important;">
            <div class="card-body">
                <div class="text-xs fw-bold text-primary text-uppercase small mb-1">Total Menu</div>
                <div class="h3 fw-bold mb-0 text-dark"><?= esc($total_menu) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 card-stat" style="border-left-color: #1cc88a !important;">
            <div class="card-body">
                <div class="text-xs fw-bold text-success text-uppercase small mb-1">Makanan</div>
                <div class="h3 fw-bold mb-0 text-dark"><?= esc($total_makanan) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 card-stat" style="border-left-color: #36b9cc !important;">
            <div class="card-body">
                <div class="text-xs fw-bold text-info text-uppercase small mb-1">Minuman</div>
                <div class="h3 fw-bold mb-0 text-dark"><?= esc($total_minuman) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 card-stat" style="border-left-color: #f6c23e !important;">
            <div class="card-body">
                <div class="text-xs fw-bold text-warning text-uppercase small mb-1">Dessert</div>
                <div class="h3 fw-bold mb-0 text-dark"><?= esc($total_dessert) ?></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
