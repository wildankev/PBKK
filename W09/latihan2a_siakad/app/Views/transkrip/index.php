<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Transkrip Nilai Mahasiswa</h3>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mahasiswa as $i => $m): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= esc($m['nim']) ?></td>
                            <td><?= esc($m['nama']) ?></td>
                            <td><?= esc($m['jurusan']) ?></td>
                            <td><?= esc($m['angkatan']) ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('transkrip/' . $m['id']) ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-text me-1"></i> Lihat Transkrip
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
