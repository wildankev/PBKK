<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Data Dosen</h3>
    <a href="<?= base_url('dosen/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Dosen
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>NIDN</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Bidang Keahlian</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dosen)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data dosen.</td></tr>
                    <?php else: ?>
                        <?php foreach ($dosen as $i => $d): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($d['nidn']) ?></td>
                                <td><?= esc($d['nama']) ?></td>
                                <td><?= esc($d['email']) ?></td>
                                <td><?= esc($d['bidang_keahlian']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('dosen/edit/' . $d['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('dosen/delete/' . $d['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus dosen ini?')">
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
