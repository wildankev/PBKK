<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Kartu Rencana Studi (KRS)</h3>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold py-3">Tambah KRS</div>
    <div class="card-body">
        <form action="<?= base_url('krs/store') ?>" method="post" class="row g-3 align-items-end">
            <?= csrf_field() ?>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Mahasiswa</label>
                <select name="mahasiswa_id" class="form-select" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php foreach ($mahasiswaList as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= esc($m['nim'] . ' - ' . $m['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Mata Kuliah</label>
                <select name="mata_kuliah_id" class="form-select" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php foreach ($mkList as $mk): ?>
                        <option value="<?= $mk['id'] ?>"><?= esc($mk['kode_mk'] . ' - ' . $mk['nama_mk'] . ' (' . $mk['sks'] . ' SKS)') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Tahun Akademik</label>
                <input type="text" name="tahun_akademik" class="form-control" value="2026/2027" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Semester</label>
                <select name="semester" class="form-select" required>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Tambah KRS
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>NIM</th>
                        <th>Mahasiswa</th>
                        <th>Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th width="70">SKS</th>
                        <th>Tahun Akademik</th>
                        <th>Semester</th>
                        <th width="90" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($krsList)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data KRS.</td></tr>
                    <?php else: ?>
                        <?php foreach ($krsList as $i => $k): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($k['nim']) ?></td>
                                <td><?= esc($k['nama_mahasiswa']) ?></td>
                                <td><?= esc($k['kode_mk']) ?></td>
                                <td><?= esc($k['nama_mk']) ?></td>
                                <td><?= esc($k['sks']) ?></td>
                                <td><?= esc($k['tahun_akademik']) ?></td>
                                <td><?= esc($k['semester']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('krs/delete/' . $k['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data KRS ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
