<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Dashboard SIAKAD</h3>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 card-stat" style="border-left-color: #1d4ed8 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small fw-bold text-primary mb-1">Total Mahasiswa</div>
                    <div class="h2 fw-bold mb-0"><?= esc($total_mahasiswa) ?></div>
                </div>
                <i class="bi bi-people-fill fs-1 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 card-stat" style="border-left-color: #059669 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small fw-bold text-success mb-1">Total Dosen</div>
                    <div class="h2 fw-bold mb-0"><?= esc($total_dosen) ?></div>
                </div>
                <i class="bi bi-person-badge-fill fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 card-stat" style="border-left-color: #0284c7 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small fw-bold text-info mb-1">Total Mata Kuliah</div>
                    <div class="h2 fw-bold mb-0"><?= esc($total_matakuliah) ?></div>
                </div>
                <i class="bi bi-book-fill fs-1 text-info opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <h5 class="fw-bold text-dark mb-2">Selamat Datang di Sistem Informasi Akademik (SIAKAD)</h5>
        <p class="text-muted mb-3">
            Kelola data mahasiswa, dosen pengampu, katalog mata kuliah, pengisian Kartu Rencana Studi (KRS), pencatatan nilai, serta perhitungan otomatis IPS dan IPK pada halaman Transkrip Nilai.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('mahasiswa') ?>" class="btn btn-primary btn-sm"><i class="bi bi-people me-1"></i> Kelola Mahasiswa</a>
            <a href="<?= base_url('krs') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-journal-check me-1"></i> Kelola KRS</a>
            <a href="<?= base_url('nilai') ?>" class="btn btn-outline-success btn-sm"><i class="bi bi-award me-1"></i> Input Nilai</a>
            <a href="<?= base_url('transkrip') ?>" class="btn btn-outline-dark btn-sm"><i class="bi bi-file-earmark-text me-1"></i> Lihat Transkrip</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
