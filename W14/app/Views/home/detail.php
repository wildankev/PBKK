<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Acara
    </a>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 p-md-5 h-100" style="border-radius: 1rem;">
                <span class="badge cat-badge align-self-start rounded-pill px-3 py-2 mb-3"><?= esc($event['category_name']) ?></span>
                <h1 class="fw-bold text-dark mb-3"><?= esc($event['title']) ?></h1>
                <p class="text-muted mb-4"><?= esc($event['description']) ?></p>

                <div class="p-4 rounded bg-light border">
                    <h6 class="fw-bold mb-3">Informasi Pelaksanaan</h6>
                    <div class="mb-2"><i class="bi bi-calendar-event me-2 text-primary"></i><strong>Tanggal:</strong> <?= esc($event['event_date']) ?></div>
                    <div class="mb-2"><i class="bi bi-clock me-2 text-primary"></i><strong>Waktu:</strong> <?= esc($event['event_time']) ?></div>
                    <div><i class="bi bi-geo-alt me-2 text-danger"></i><strong>Lokasi:</strong> <?= esc($event['venue']) ?></div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 1rem;">
                <h5 class="fw-bold mb-3">Pilih Kategori &amp; Pesan Tiket</h5>

                <?php if (! session()->get('logged_in')): ?>
                    <div class="alert alert-info small">
                        Silakan <a href="<?= base_url('login') ?>" class="fw-bold">login</a> terlebih dahulu untuk melakukan pemesanan tiket.
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('bookings/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Tiket</label>
                        <select name="ticket_type_id" class="form-select" required>
                            <?php foreach ($ticketTypes as $tt): ?>
                                <?php $sisa = max(0, (int) $tt['quota'] - (int) $tt['sold']); ?>
                                <option value="<?= $tt['id'] ?>" <?= $sisa <= 0 ? 'disabled' : '' ?>>
                                    <?= esc($tt['name']) ?> - Rp <?= number_format((int) $tt['price'], 0, ',', '.') ?> (Sisa: <?= $sisa ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jumlah Tiket</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="5" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Metode Pembayaran (Simulasi)</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Transfer Bank (Simulasi)">Transfer Bank (Simulasi)</option>
                            <option value="E-Wallet QRIS (Simulasi)">E-Wallet QRIS (Simulasi)</option>
                        </select>
                    </div>

                    <?php if (session()->get('logged_in')): ?>
                        <button type="submit" class="btn btn-indigo w-100 py-2 fw-semibold">
                            <i class="bi bi-bag-check me-1"></i> Pesan Tiket Sekarang
                        </button>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-indigo w-100 py-2 fw-semibold">Login untuk Memesan</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
