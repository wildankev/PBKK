<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><?= $event ? 'Edit Acara' : 'Tambah Acara Baru' ?></h3>
    <a href="<?= base_url('admin/events') ?>" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card border-0 shadow-sm" style="max-width: 780px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label fw-semibold">Judul Acara *</label>
                    <input type="text" name="title" class="form-control" value="<?= esc(old('title', $event['title'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Kategori *</label>
                    <?php $selCat = (string) old('category_id', $event['category_id'] ?? ''); ?>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $selCat === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-semibold">Lokasi / Venue *</label>
                    <input type="text" name="venue" class="form-control" value="<?= esc(old('venue', $event['venue'] ?? '')) ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Tanggal *</label>
                    <input type="date" name="event_date" class="form-control" value="<?= esc(old('event_date', $event['event_date'] ?? '2026-12-30')) ?>" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-semibold">Waktu *</label>
                    <input type="text" name="event_time" class="form-control" value="<?= esc(old('event_time', $event['event_time'] ?? '09:00 WIB')) ?>" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-semibold">Status *</label>
                    <?php $st = old('status', $event['status'] ?? 'published'); ?>
                    <select name="status" class="form-select" required>
                        <option value="published" <?= $st === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= $st === 'draft' ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>
            </div>
            <?php if (! $event): ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga Tiket Regular (Rp) *</label>
                        <input type="number" name="regular_price" class="form-control" value="<?= esc(old('regular_price', '50000')) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kuota Tiket Regular *</label>
                        <input type="number" name="regular_quota" class="form-control" value="<?= esc(old('regular_quota', '100')) ?>" required>
                    </div>
                </div>
            <?php endif; ?>
            <div class="mb-4">
                <label class="form-label fw-semibold">Deskripsi Acara</label>
                <textarea name="description" class="form-control" rows="3"><?= esc(old('description', $event['description'] ?? '')) ?></textarea>
            </div>
            <button type="submit" class="btn btn-indigo px-4">Simpan Acara</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
