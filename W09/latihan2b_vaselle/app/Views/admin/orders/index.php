<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-4">Manage Orders</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer / Recipient</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th width="220">Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan masuk.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td class="fw-bold">#<?= esc($o['id']) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($o['recipient_name']) ?></div>
                                    <div class="small text-muted"><?= esc($o['phone']) ?> | <?= esc($o['shipping_address']) ?></div>
                                </td>
                                <td class="small">
                                    <?php foreach ($o['items'] as $it): ?>
                                        <div><?= esc($it['product_name']) ?> x<?= esc($it['quantity']) ?></div>
                                    <?php endforeach; ?>
                                </td>
                                <td class="fw-semibold">Rp <?= number_format((int) $o['total_amount'], 0, ',', '.') ?></td>
                                <td class="small"><?= esc($o['payment_method']) ?></td>
                                <td><span class="badge bg-dark"><?= esc($o['status']) ?></span></td>
                                <td>
                                    <form action="<?= base_url('admin/orders/status/' . $o['id']) ?>" method="post" class="d-flex gap-1">
                                        <?= csrf_field() ?>
                                        <select name="status" class="form-select form-select-sm">
                                            <?php foreach (['Pending', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $st): ?>
                                                <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-dark">Save</button>
                                    </form>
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
