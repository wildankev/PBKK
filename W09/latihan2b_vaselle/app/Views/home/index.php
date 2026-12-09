<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<section class="py-5 text-center" style="background: linear-gradient(180deg, #f3efe8 0%, #faf8f5 100%); border-bottom: 1px solid #ece7df;">
    <div class="container py-4">
        <span class="cat-pill text-uppercase d-block mb-2">CURATED HOME DECOR</span>
        <h1 class="display-5 fw-bold text-dark mb-3">Objects of Elegance</h1>
        <p class="lead text-muted mx-auto mb-4" style="max-width: 600px;">
            Koleksi vas porselen, keramik artistik, dan dekorasi meja pilihan untuk menghadirkan keanggunan abadi di setiap sudut ruangan Anda.
        </p>
        <a href="#collection" class="btn btn-gold px-4 py-2">Explore Collection</a>
    </div>
</section>

<section id="collection" class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Selected Pieces</h3>
        <span class="text-muted small"><?= count($products) ?> curated items</span>
    </div>

    <div class="row g-4">
        <?php foreach ($products as $p): ?>
            <div class="col-md-4">
                <div class="card card-product h-100 p-3">
                    <div class="rounded mb-3 d-flex align-items-center justify-content-center overflow-hidden" style="height: 220px; background: #f3efe8;">
                        <?php if (! empty($p['image']) && is_file(FCPATH . 'uploads/products/' . $p['image'])): ?>
                            <img src="<?= base_url('uploads/products/' . $p['image']) ?>" alt="<?= esc($p['name']) ?>" class="w-100 h-100" style="object-fit: cover;">
                        <?php else: ?>
                            <div class="text-center text-muted">
                                <i class="bi bi-flower2 display-4" style="color: #b08d57;"></i>
                                <div class="small mt-1"><?= esc($p['category']) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-0 d-flex flex-column">
                        <span class="cat-pill mb-1"><?= esc($p['category']) ?></span>
                        <h5 class="fw-bold text-dark mb-2"><?= esc($p['name']) ?></h5>
                        <p class="text-muted small flex-grow-1"><?= esc($p['description']) ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <span class="fw-bold fs-5 text-dark">Rp <?= number_format((int) $p['price'], 0, ',', '.') ?></span>
                            <a href="<?= base_url('product/' . $p['id']) ?>" class="btn btn-sm btn-gold px-3">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?= $this->endSection() ?>
