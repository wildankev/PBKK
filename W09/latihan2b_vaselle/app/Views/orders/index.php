<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4">My Orders</h2>

    <?php if (empty($orders)): ?>
        <div class="card border-0 shadow-sm p-5 text-center">
            <p class="text-muted mb-3">Anda belum memiliki riwayat pesanan.</p>
            <div><a href="<?= base_url('/') ?>#collection" class="btn btn-gold">Explore Collection</a></div>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="card border-0 shadow-sm mb-3 p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-3 border-bottom">
                    <div>
                        <span class="fw-bold">Order #<?= esc($order['id']) ?></span>
                        <span class="text-muted small ms-2"><?= esc($order['created_at']) ?></span>
                    </div>
                    <span class="badge bg-dark"><?= esc($order['status']) ?></span>
                </div>
                <ul class="list-unstyled mb-3 small">
                    <?php foreach ($order['items'] as $it): ?>
                        <li class="d-flex justify-content-between py-1">
                            <span><?= esc($it['product_name']) ?> x <?= esc($it['quantity']) ?></span>
                            <span>Rp <?= number_format((int) $it['subtotal'], 0, ',', '.') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                    <span class="text-muted">Metode: <?= esc($order['payment_method']) ?> | Penerima: <?= esc($order['recipient_name']) ?></span>
                    <span class="fw-bold fs-6">Total: Rp <?= number_format((int) $order['total_amount'], 0, ',', '.') ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
