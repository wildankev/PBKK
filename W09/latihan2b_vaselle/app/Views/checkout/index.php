<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4">Checkout</h2>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Shipping Information</h5>
                <form action="<?= base_url('checkout') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Recipient Name</label>
                        <input type="text" name="recipient_name" class="form-control" value="<?= esc(old('recipient_name', session()->get('name'))) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= esc(old('phone')) ?>" placeholder="08123456789" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Shipping Address</label>
                        <textarea name="shipping_address" class="form-control" rows="3" placeholder="Alamat lengkap pengiriman..." required><?= esc(old('shipping_address')) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Order Notes (Optional)</label>
                        <input type="text" name="notes" class="form-control" value="<?= esc(old('notes')) ?>" placeholder="Catatan untuk kurir...">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Payment Method</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Transfer Bank (Simulasi)">Transfer Bank (Simulasi)</option>
                            <option value="Cash on Delivery (COD)">Cash on Delivery (COD)</option>
                        </select>
                        <div class="form-text">Pembayaran pada aplikasi ini masih berupa simulasi.</div>
                    </div>
                    <button type="submit" class="btn btn-gold w-100 py-2 fw-semibold">Place Order</button>
                </form>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Order Summary</h5>
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($cart as $item): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold"><?= esc($item['name']) ?></div>
                                <small class="text-muted">Qty: <?= esc($item['quantity']) ?></small>
                            </div>
                            <span>Rp <?= number_format((int) $item['price'] * (int) $item['quantity'], 0, ',', '.') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <span class="fw-bold fs-5">Total</span>
                    <span class="fw-bold fs-5" style="color: #b08d57;">Rp <?= number_format((int) $total, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
