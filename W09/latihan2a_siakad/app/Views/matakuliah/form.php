<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><?= $row ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' ?></h3>
    <a href="<?= base_url('matakuliah') ?>" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0" style="max-width: 700px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Kode MK</label>
                    <input type="text" name="kode_mk" class="form-control" value="<?= esc(old('kode_mk', $row['kode_mk'] ?? '')) ?>" placeholder="IF301" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">SKS</label>
                    <input type="number" name="sks" class="form-control" min="1" max="6" value="<?= esc(old('sks', $row['sks'] ?? '3')) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Semester</label>
                    <input type="number" name="semester" class="form-control" min="1" max="8" value="<?= esc(old('semester', $row['semester'] ?? '5')) ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Mata Kuliah</label>
                <input type="text" name="nama_mk" class="form-control" value="<?= esc(old('nama_mk', $row['nama_mk'] ?? '')) ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Dosen Pengampu</label>
                <?php $selectedDosen = (string) old('dosen_id', $row['dosen_id'] ?? ''); ?>
                <select name="dosen_id" class="form-select">
                    <option value="">-- Pilih Dosen --</option>
                    <?php foreach ($dosenList as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= $selectedDosen === (string) $d['id'] ? 'selected' : '' ?>>
                            <?= esc($d['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
