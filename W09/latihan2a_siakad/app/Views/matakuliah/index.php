<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Data Mata Kuliah</h3>
    <a href="<?= base_url('matakuliah/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mata Kuliah
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th width="80">SKS</th>
                        <th width="100">Semester</th>
                        <th>Dosen</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($matakuliah)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data mata kuliah.</td></tr>
                    <?php else: ?>
                        <?php foreach ($matakuliah as $i => $mk): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($mk['kode_mk']) ?></td>
                                <td><?= esc($mk['nama_mk']) ?></td>
                                <td><?= esc($mk['sks']) ?></td>
                                <td>Semester <?= esc($mk['semester']) ?></td>
                                <td><?= esc($mk['nama_dosen'] ?? '-') ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('matakuliah/edit/' . $mk['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('matakuliah/delete/' . $mk['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus mata kuliah ini?')">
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
