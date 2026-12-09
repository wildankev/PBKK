<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">My E-Tickets</h3>
        <a href="<?= base_url('my-bookings') ?>" class="btn btn-outline-secondary btn-sm">Riwayat Booking</a>
    </div>

    <?php if (empty($tickets)): ?>
        <div class="card border-0 shadow-sm p-5 text-center text-muted">
            Belum ada e-ticket yang diterbitkan. Selesaikan pembayaran terlebih dahulu.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($tickets as $t): ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 1rem;">
                        <div class="card-header text-white py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(90deg, #312e81 0%, #4338ca 100%);">
                            <span class="fw-bold"><i class="bi bi-ticket-perforated-fill me-2"></i>TIKETIN E-TICKET</span>
                            <span class="badge <?= $t['status'] === 'valid' ? 'bg-success' : 'bg-secondary' ?> text-uppercase">
                                <?= esc($t['status']) ?>
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <span class="badge cat-badge rounded-pill px-2 py-1 mb-2"><?= esc($t['ticket_name']) ?></span>
                                    <h5 class="fw-bold text-dark mb-2"><?= esc($t['event_title']) ?></h5>
                                    <div class="small text-muted mb-1"><i class="bi bi-person me-1"></i>Pemegang: <strong><?= esc($t['attendee_name']) ?></strong></div>
                                    <div class="small text-muted mb-1"><i class="bi bi-calendar3 me-1"></i><?= esc($t['event_date']) ?> | <?= esc($t['event_time']) ?></div>
                                    <div class="small text-muted mb-2"><i class="bi bi-geo-alt me-1"></i><?= esc($t['venue']) ?></div>
                                    <div class="small">Kode Booking: <code><?= esc($t['booking_code']) ?></code></div>
                                </div>
                                <div class="col-4 text-center border-start">
                                    <div class="p-2 bg-light rounded border d-inline-block mb-2">
                                        <i class="bi bi-qr-code" style="font-size: 4rem; color: #1e1b4b;"></i>
                                    </div>
                                    <div class="fw-bold small text-primary"><?= esc($t['ticket_code']) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
