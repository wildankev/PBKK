<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Data Mahasiswa</h3>
    <a href="<?= base_url('mahasiswa/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th>Email</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mahasiswa)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data mahasiswa.</td></tr>
                    <?php else: ?>
                        <?php foreach ($mahasiswa as $i => $m): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($m['nim']) ?></td>
                                <td><?= esc($m['nama']) ?></td>
                                <td><?= esc($m['jenis_kelamin']) ?></td>
                                <td><?= esc($m['jurusan']) ?></td>
                                <td><?= esc($m['angkatan']) ?></td>
                                <td><?= esc($m['email']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('mahasiswa/edit/' . $m['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('mahasiswa/delete/' . $m['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus mahasiswa ini?')">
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
