<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><?= $menu ? 'Edit Menu' : 'Tambah Menu' ?></h3>
    <a href="<?= base_url('menu') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0" style="max-width: 700px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="nama_menu" class="form-label fw-semibold">Nama Menu</label>
                <input type="text" class="form-control" id="nama_menu" name="nama_menu"
                       value="<?= esc(old('nama_menu', $menu['nama_menu'] ?? '')) ?>" placeholder="Contoh: Jus Jambu" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label fw-semibold">Kategori</label>
                    <?php $selectedKat = old('kategori', $menu['kategori'] ?? 'Makanan'); ?>
                    <select class="form-select" id="kategori" name="kategori" required>
                        <option value="Makanan" <?= $selectedKat === 'Makanan' ? 'selected' : '' ?>>Makanan</option>
                        <option value="Minuman" <?= $selectedKat === 'Minuman' ? 'selected' : '' ?>>Minuman</option>
                        <option value="Dessert" <?= $selectedKat === 'Dessert' ? 'selected' : '' ?>>Dessert</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" class="form-control" id="harga" name="harga" min="1"
                           value="<?= esc(old('harga', $menu['harga'] ?? '')) ?>" placeholder="Contoh: 10000" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"
                          placeholder="Deskripsi singkat menu..."><?= esc(old('deskripsi', $menu['deskripsi'] ?? '')) ?></textarea>
            </div>

            <div class="mb-4">
                <label for="foto" class="form-label fw-semibold">Foto Menu</label>
                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                <div class="form-text">Format gambar (JPG, PNG, WEBP), maksimal 2 MB.</div>
                <?php if (! empty($menu['foto']) && is_file(FCPATH . 'uploads/menu/' . $menu['foto'])): ?>
                    <div class="mt-2">
                        <img src="<?= base_url('uploads/menu/' . $menu['foto']) ?>" alt="Preview" class="rounded border" style="height: 80px;">
                    </div>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
                <a href="<?= base_url('menu') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
