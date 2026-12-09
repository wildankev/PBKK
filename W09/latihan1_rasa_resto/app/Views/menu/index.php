<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Daftar Menu</h3>
    <a href="<?= base_url('menu/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Menu
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th width="90">Foto</th>
                        <th>Nama Menu</th>
                        <th width="120">Kategori</th>
                        <th width="140">Harga</th>
                        <th>Deskripsi</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($menus)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data menu.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($menus as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <?php if (! empty($row['foto']) && is_file(FCPATH . 'uploads/menu/' . $row['foto'])): ?>
                                        <img src="<?= base_url('uploads/menu/' . $row['foto']) ?>" alt="<?= esc($row['nama_menu']) ?>" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 60px;">
                                            <i class="bi bi-image fs-4"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= esc($row['nama_menu']) ?></td>
                                <td>
                                    <?php
                                        $badge = match ($row['kategori']) {
                                            'Makanan' => 'bg-success',
                                            'Minuman' => 'bg-info text-dark',
                                            default   => 'bg-warning text-dark',
                                        };
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= esc($row['kategori']) ?></span>
                                </td>
                                <td class="fw-semibold">Rp <?= number_format((int) $row['harga'], 0, ',', '.') ?></td>
                                <td class="text-muted small"><?= esc($row['deskripsi']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('menu/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('menu/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus menu ini?')">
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
