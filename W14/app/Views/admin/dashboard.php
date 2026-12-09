<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Dashboard Pengelola TIKETIN</h3>
    <a href="<?= base_url('admin/events/create') ?>" class="btn btn-indigo"><i class="bi bi-plus-lg me-1"></i> Buat Acara Baru</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted fw-bold text-uppercase mb-1">Total Acara</div>
            <div class="h2 fw-bold mb-0 text-primary"><?= esc($total_events) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted fw-bold text-uppercase mb-1">Total Pemesanan</div>
            <div class="h2 fw-bold mb-0 text-dark"><?= esc($total_bookings) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted fw-bold text-uppercase mb-1">Tiket Terjual</div>
            <div class="h2 fw-bold mb-0 text-info"><?= esc($tickets_sold) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted fw-bold text-uppercase mb-1">Total Pendapatan</div>
            <div class="h4 fw-bold mb-0 text-success">Rp <?= number_format((int) $total_revenue, 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <h5 class="fw-bold mb-3">Laporan Penjualan Tiket per Acara</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Acara</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Tiket Terjual</th>
                    <th>Estimasi Nilai Penjualan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($event_sales as $es): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($es['title']) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= esc($es['category_name']) ?></span></td>
                        <td><?= esc($es['event_date']) ?></td>
                        <td><?= esc($es['sold_count']) ?> tiket</td>
                        <td class="fw-semibold">Rp <?= number_format((int) $es['est_revenue'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
