<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><?= $row ? 'Edit Nilai Mahasiswa' : 'Input Nilai Mahasiswa' ?></h3>
    <a href="<?= base_url('nilai') ?>" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0" style="max-width: 700px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>

            <?php if ($row): ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Mahasiswa &amp; Mata Kuliah</label>
                    <input type="text" class="form-control bg-light" value="<?= esc($row['nim'] . ' - ' . $row['nama_mahasiswa'] . ' | ' . $row['kode_mk'] . ' - ' . $row['nama_mk']) ?>" readonly>
                </div>
            <?php else: ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih KRS Mahasiswa</label>
                    <select name="krs_id" class="form-select" required>
                        <option value="">-- Pilih KRS --</option>
                        <?php foreach ($krsList as $k): ?>
                            <option value="<?= $k['id'] ?>">
                                <?= esc($k['nim'] . ' - ' . $k['nama_mahasiswa'] . ' | ' . $k['kode_mk'] . ' - ' . $k['nama_mk'] . ' (' . $k['semester'] . ' ' . $k['tahun_akademik'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="mb-4">
                <label class="form-label fw-semibold">Nilai Angka (0 - 100)</label>
                <input type="number" step="0.01" min="0" max="100" name="nilai_angka" class="form-control"
                       value="<?= esc(old('nilai_angka', $row['nilai_angka'] ?? '')) ?>" required>
                <div class="form-text">Konversi otomatis: >=86 (A / 4.0), >=76 (AB / 3.5), >=66 (B / 3.0), >=61 (BC / 2.5), >=56 (C / 2.0), >=41 (D / 1.0), &lt;41 (E / 0.0).</div>
            </div>

            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan Nilai</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
