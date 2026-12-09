<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Transkrip Nilai</h3>
        <div class="text-muted small">
            <?= esc($mahasiswa['nama']) ?> (<?= esc($mahasiswa['nim']) ?>) - <?= esc($mahasiswa['jurusan']) ?> (Angkatan <?= esc($mahasiswa['angkatan']) ?>)
        </div>
    </div>
    <a href="<?= base_url('transkrip') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 card-stat" style="border-left-color: #1d4ed8 !important;">
            <div class="card-body">
                <div class="text-uppercase small fw-bold text-primary mb-1">Total SKS Lulus / Diambil</div>
                <div class="h2 fw-bold mb-0"><?= esc($totalSks) ?> SKS</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0 card-stat" style="border-left-color: #059669 !important;">
            <div class="card-body">
                <div class="text-uppercase small fw-bold text-success mb-1">Indeks Prestasi Kumulatif (IPK)</div>
                <div class="h2 fw-bold mb-0"><?= number_format((float) $ipk, 2) ?></div>
            </div>
        </div>
    </div>
</div>

<?php if (empty($grouped)): ?>
    <div class="card shadow-sm border-0">
        <div class="card-body text-center text-muted py-5">
            Belum ada nilai yang tercatat untuk mahasiswa ini.
        </div>
    </div>
<?php else: ?>
    <?php foreach ($grouped as $g): ?>
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold text-dark">Semester <?= esc($g['semester']) ?> (<?= esc($g['tahun_akademik']) ?>)</span>
                <span class="badge bg-primary fs-6">IPS: <?= number_format((float) $g['ips'], 2) ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Kode MK</th>
                                <th>Mata Kuliah</th>
                                <th width="80">SKS</th>
                                <th>Nilai Angka</th>
                                <th>Nilai Huruf</th>
                                <th>Bobot</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($g['items'] as $idx => $item): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td class="fw-semibold"><?= esc($item['kode_mk']) ?></td>
                                    <td><?= esc($item['nama_mk']) ?></td>
                                    <td><?= esc($item['sks']) ?></td>
                                    <td><?= number_format((float) $item['nilai_angka'], 2) ?></td>
                                    <td><span class="badge bg-success"><?= esc($item['nilai_huruf']) ?></span></td>
                                    <td><?= number_format((float) $item['bobot'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="7" class="fw-semibold text-end">
                                    Total: <?= esc($g['sks']) ?> SKS, IPS <?= number_format((float) $g['ips'], 2) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="alert alert-info fw-semibold">
        IPK Kumulatif sampai semester ini: <?= number_format((float) $ipk, 2) ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
