<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Kelola Acara</h3>
    <a href="<?= base_url('admin/events/create') ?>" class="btn btn-indigo"><i class="bi bi-plus-lg me-1"></i> Tambah Acara</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Judul Acara</th>
                        <th>Kategori</th>
                        <th>Jadwal &amp; Lokasi</th>
                        <th>Kuota / Terjual</th>
                        <th>Status</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $i => $e): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= esc($e['title']) ?></td>
                            <td><?= esc($e['category_name']) ?></td>
                            <td class="small">
                                <div><?= esc($e['event_date']) ?> | <?= esc($e['event_time']) ?></div>
                                <div class="text-muted"><?= esc($e['venue']) ?></div>
                            </td>
                            <td class="small"><?= esc($e['total_sold']) ?> / <?= esc($e['total_quota']) ?></td>
                            <td>
                                <span class="badge <?= $e['status'] === 'published' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= esc(ucfirst($e['status'])) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/events/edit/' . $e['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="<?= base_url('admin/events/delete/' . $e['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus acara ini?')">
                                    <i class="bi bi-trash"></i>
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
