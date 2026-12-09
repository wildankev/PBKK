<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-4">Validasi Check-in Tiket (Officer)</h3>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-qr-code-scan me-2 text-primary"></i>Verifikasi Kode E-Ticket</h5>
            <form action="<?= base_url('officer/validate') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Masukkan Kode Tiket</label>
                    <input type="text" name="ticket_code" class="form-control form-control-lg" placeholder="Contoh: TKT-ITS-2026001" required autofocus>
                    <div class="form-text">Tiket berstatus <code>VALID</code> akan otomatis ditandai menjadi <code>USED</code> saat check-in.</div>
                </div>
                <button type="submit" class="btn btn-indigo w-100 py-2 fw-semibold">Verifikasi &amp; Check-in</button>
            </form>

            <?php if (! empty($lastTicket)): ?>
                <div class="mt-4 p-3 rounded bg-light border small">
                    <div class="fw-bold mb-1">Detail Tiket Terakhir Diperiksa:</div>
                    <div>Kode: <code><?= esc($lastTicket['ticket_code']) ?></code></div>
                    <div>Acara: <?= esc($lastTicket['event_title']) ?></div>
                    <div>Pemegang: <?= esc($lastTicket['attendee_name']) ?> (<?= esc($lastTicket['ticket_name']) ?>)</div>
                    <div>Status: <span class="badge bg-dark text-uppercase"><?= esc($lastTicket['status']) ?></span></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Riwayat Check-in Terbaru</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Peserta</th>
                            <th>Acara</th>
                            <th>Waktu Check-in</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($history)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada tiket yang check-in.</td></tr>
                        <?php else: ?>
                            <?php foreach ($history as $h): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= esc($h['ticket_code']) ?></td>
                                    <td><?= esc($h['attendee_name']) ?></td>
                                    <td class="small"><?= esc($h['event_title']) ?> (<?= esc($h['ticket_name']) ?>)</td>
                                    <td class="small text-muted"><?= esc($h['checked_in_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
