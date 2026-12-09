<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><?= $row ? 'Edit Dosen' : 'Tambah Dosen' ?></h3>
    <a href="<?= base_url('dosen') ?>" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0" style="max-width: 700px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">NIDN</label>
                <input type="text" name="nidn" class="form-control" value="<?= esc(old('nidn', $row['nidn'] ?? '')) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama & Gelar</label>
                <input type="text" name="nama" class="form-control" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email', $row['email'] ?? '')) ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Bidang Keahlian</label>
                <input type="text" name="bidang_keahlian" class="form-control" value="<?= esc(old('bidang_keahlian', $row['bidang_keahlian'] ?? '')) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
