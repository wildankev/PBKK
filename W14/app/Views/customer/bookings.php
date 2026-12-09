<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">My Bookings</h3>
        <a href="<?= base_url('/') ?>" class="btn btn-outline-primary btn-sm">Jelajahi Acara Lain</a>
    </div>

    <?php if (empty($bookings)): ?>
        <div class="card border-0 shadow-sm p-5 text-center text-muted">
            Belum ada pemesanan tiket.
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode Booking</th>
                                <th>Acara &amp; Jadwal</th>
                                <th>Kategori Tiket</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                                <th width="160" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $b): ?>
                                <?php
                                    $badge = match ($b['status']) {
                                        'paid'      => 'bg-success',
                                        'pending'   => 'bg-warning text-dark',
                                        default     => 'bg-danger',
                                    };
                                ?>
                                <tr>
                                    <td class="fw-bold"><?= esc($b['booking_code']) ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($b['event_title']) ?></div>
                                        <div class="small text-muted"><?= esc($b['event_date']) ?> | <?= esc($b['venue']) ?></div>
                                    </td>
                                    <td><?= esc($b['ticket_name']) ?></td>
                                    <td><?= esc($b['quantity']) ?></td>
                                    <td class="fw-semibold">Rp <?= number_format((int) $b['total_price'], 0, ',', '.') ?></td>
                                    <td class="small"><?= esc($b['payment_method']) ?></td>
                                    <td><span class="badge <?= $badge ?> text-uppercase"><?= esc($b['status']) ?></span></td>
                                    <td class="text-center">
                                        <?php if ($b['status'] === 'pending'): ?>
                                            <form action="<?= base_url('my-bookings/pay/' . $b['id']) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-indigo">Bayar Sekarang</button>
                                            </form>
                                        <?php elseif ($b['status'] === 'paid'): ?>
                                            <a href="<?= base_url('my-tickets') ?>" class="btn btn-sm btn-outline-success">Lihat E-Ticket</a>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
