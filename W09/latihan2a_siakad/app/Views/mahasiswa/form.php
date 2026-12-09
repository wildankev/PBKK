<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><?= $row ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' ?></h3>
    <a href="<?= base_url('mahasiswa') ?>" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0" style="max-width: 700px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">NIM</label>
                    <input type="text" name="nim" class="form-control" value="<?= esc(old('nim', $row['nim'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Angkatan</label>
                    <input type="number" name="angkatan" class="form-control" value="<?= esc(old('angkatan', $row['angkatan'] ?? '2024')) ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                    <?php $jk = old('jenis_kelamin', $row['jenis_kelamin'] ?? 'Laki-laki'); ?>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki" <?= $jk === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="Perempuan" <?= $jk === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" value="<?= esc(old('jurusan', $row['jurusan'] ?? 'Teknik Informatika')) ?>" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email', $row['email'] ?? '')) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
