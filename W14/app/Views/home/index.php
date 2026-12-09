<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5 text-white" style="background: linear-gradient(135deg, #312e81 0%, #4338ca 100%);">
    <div class="container py-3 text-center">
        <span class="badge bg-light text-primary rounded-pill px-3 py-2 mb-3 fw-bold">E-TICKETING &amp; EVENT PLATFORM</span>
        <h1 class="display-5 fw-bold mb-2">Temukan &amp; Pesan Tiket Acara Favoritmu</h1>
        <p class="opacity-75 mx-auto mb-4" style="max-width: 620px;">
            Seminar teknologi, konser kampus, pelatihan kerangka kerja, pameran digital, hingga diskusi komunitas dalam satu sistem pemesanan tiket elektronik terpadu.
        </p>

        <form action="<?= base_url('/') ?>" method="get" class="mx-auto" style="max-width: 640px;">
            <div class="input-group input-group-lg shadow">
                <input type="text" name="q" class="form-control border-0" value="<?= esc($keyword ?? '') ?>" placeholder="Cari nama acara atau lokasi...">
                <button class="btn btn-dark px-4" type="submit"><i class="bi bi-search me-1"></i> Cari</button>
            </div>
        </form>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
        <a href="<?= base_url('/') ?>" class="btn btn-sm rounded-pill px-3 <?= empty($active_cat) ? 'btn-indigo' : 'btn-outline-secondary' ?>">
            Semua Kategori
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= base_url('/?category=' . urlencode($cat['slug'])) ?>"
               class="btn btn-sm rounded-pill px-3 <?= ($active_cat ?? '') === $cat['slug'] ? 'btn-indigo' : 'btn-outline-secondary' ?>">
                <?= esc($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Katalog Acara Tersedia</h3>
        <span class="text-muted small"><?= count($events) ?> acara aktif</span>
    </div>

    <?php if (empty($events)): ?>
        <div class="card border-0 shadow-sm p-5 text-center text-muted">
            Tidak ada acara yang cocok dengan pencarian Anda.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($events as $ev): ?>
                <div class="col-md-4">
                    <div class="card card-event h-100 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge cat-badge rounded-pill px-3 py-2"><?= esc($ev['category_name']) ?></span>
                            <span class="small text-muted"><i class="bi bi-ticket-detailed me-1"></i>Sisa <?= esc($ev['remaining_quota'] ?? 0) ?></span>
                        </div>
                        <h5 class="fw-bold text-dark mt-2 mb-2"><?= esc($ev['title']) ?></h5>
                        <p class="small text-muted flex-grow-1"><?= esc($ev['description']) ?></p>

                        <div class="small text-secondary mb-3">
                            <div><i class="bi bi-calendar3 me-2 text-primary"></i><?= esc($ev['event_date']) ?> | <?= esc($ev['event_time']) ?></div>
                            <div><i class="bi bi-geo-alt me-2 text-danger"></i><?= esc($ev['venue']) ?></div>
                        </div>

                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-muted">Mulai dari</div>
                                <div class="fw-bold text-primary fs-6">Rp <?= number_format((int) ($ev['min_price'] ?? 0), 0, ',', '.') ?></div>
                            </div>
                            <a href="<?= base_url('events/' . $ev['slug']) ?>" class="btn btn-sm btn-indigo px-3">Pesan Tiket</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
