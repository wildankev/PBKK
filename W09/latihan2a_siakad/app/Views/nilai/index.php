<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Data Nilai Mahasiswa</h3>
    <a href="<?= base_url('nilai/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Input Nilai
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
                        <th>Nama Mahasiswa</th>
                        <th>Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th width="70">SKS</th>
                        <th>Nilai Angka</th>
                        <th>Nilai Huruf</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($nilaiList)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data nilai.</td></tr>
                    <?php else: ?>
                        <?php foreach ($nilaiList as $i => $n): ?>
                            <?php
                                $badge = match ($n['nilai_huruf']) {
                                    'A'  => 'bg-success',
                                    'AB' => 'bg-primary',
                                    'B'  => 'bg-info text-dark',
                                    'BC' => 'bg-warning text-dark',
                                    'C'  => 'bg-secondary',
                                    default => 'bg-danger',
                                };
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($n['nim']) ?></td>
                                <td><?= esc($n['nama_mahasiswa']) ?></td>
                                <td><?= esc($n['kode_mk']) ?></td>
                                <td><?= esc($n['nama_mk']) ?></td>
                                <td><?= esc($n['sks']) ?></td>
                                <td><?= number_format((float) $n['nilai_angka'], 2) ?></td>
                                <td><span class="badge <?= $badge ?>"><?= esc($n['nilai_huruf']) ?></span></td>
                                <td class="text-center">
                                    <a href="<?= base_url('nilai/edit/' . $n['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('nilai/delete/' . $n['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus nilai ini?')">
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
