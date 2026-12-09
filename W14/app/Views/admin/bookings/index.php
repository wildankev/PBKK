<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-4">Kelola Pemesanan &amp; Pembayaran</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pemesan</th>
                        <th>Acara &amp; Tiket</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th width="210">Ubah Status</th>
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
                            <td class="small">
                                <div class="fw-semibold"><?= esc($b['customer_name']) ?></div>
                                <div class="text-muted"><?= esc($b['customer_email']) ?></div>
                            </td>
                            <td class="small">
                                <div class="fw-semibold"><?= esc($b['event_title']) ?></div>
                                <div class="text-muted"><?= esc($b['ticket_name']) ?></div>
                            </td>
                            <td><?= esc($b['quantity']) ?></td>
                            <td class="fw-semibold">Rp <?= number_format((int) $b['total_price'], 0, ',', '.') ?></td>
                            <td class="small"><?= esc($b['payment_method']) ?></td>
                            <td><span class="badge <?= $badge ?> text-uppercase"><?= esc($b['status']) ?></span></td>
                            <td>
                                <form action="<?= base_url('admin/bookings/status/' . $b['id']) ?>" method="post" class="d-flex gap-1">
                                    <?= csrf_field() ?>
                                    <select name="status" class="form-select form-select-sm">
                                        <?php foreach (['pending', 'paid', 'cancelled'] as $st): ?>
                                            <option value="<?= $st ?>" <?= $b['status'] === $st ? 'selected' : '' ?>><?= strtoupper($st) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-indigo">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
