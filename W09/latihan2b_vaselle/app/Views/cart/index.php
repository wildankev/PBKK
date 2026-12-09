<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4">Shopping Cart</h2>

    <?php if (empty($cart)): ?>
        <div class="card border-0 shadow-sm p-5 text-center">
            <i class="bi bi-bag-x display-4 text-muted mb-3"></i>
            <h5 class="text-muted mb-3">Keranjang belanja Anda masih kosong.</h5>
            <div>
                <a href="<?= base_url('/') ?>#collection" class="btn btn-gold px-4">Continue Shopping</a>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th width="200">Quantity</th>
                            <th>Subtotal</th>
                            <th width="100" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $id => $item): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= esc($item['name']) ?></div>
                                    <div class="small text-muted"><?= esc($item['category']) ?></div>
                                </td>
                                <td>Rp <?= number_format((int) $item['price'], 0, ',', '.') ?></td>
                                <td>
                                    <form action="<?= base_url('cart/update/' . $id) ?>" method="post" class="d-flex gap-2">
                                        <?= csrf_field() ?>
                                        <input type="number" name="quantity" class="form-control form-control-sm" value="<?= esc($item['quantity']) ?>" min="1" max="<?= esc($item['stock']) ?>" style="width: 75px;">
                                        <button type="submit" class="btn btn-sm btn-outline-dark">Update</button>
                                    </form>
                                </td>
                                <td class="fw-semibold">Rp <?= number_format((int) $item['price'] * (int) $item['quantity'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('cart/remove/' . $id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus item ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 pt-3 border-top">
                <a href="<?= base_url('/') ?>#collection" class="btn btn-outline-secondary">Continue Shopping</a>
                <div class="d-flex align-items-center gap-4">
                    <div class="fs-5 fw-bold">Total: Rp <?= number_format((int) $total, 0, ',', '.') ?></div>
                    <a href="<?= base_url('checkout') ?>" class="btn btn-gold px-4 py-2">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
