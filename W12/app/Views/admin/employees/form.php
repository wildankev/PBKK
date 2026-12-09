<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><?= $employee ? 'Edit Employee' : 'Add New Employee' ?></h3>
    <a href="<?= base_url('admin/employees') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Employees
    </a>
</div>

<div class="card border-0 shadow-sm" style="max-width: 780px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Employee Code *</label>
                    <input type="text" name="employee_code" class="form-control" value="<?= esc(old('employee_code', $employee['employee_code'] ?? '')) ?>" placeholder="EMP-003" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Full Name *</label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $employee['name'] ?? '')) ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Email *</label>
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $employee['email'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= esc(old('phone', $employee['phone'] ?? '')) ?>" placeholder="08xxxxxxxxxx">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Position *</label>
                    <input type="text" name="position" class="form-control" value="<?= esc(old('position', $employee['position'] ?? '')) ?>" placeholder="Store Manager" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Hire Date</label>
                    <input type="date" name="hire_date" class="form-control" value="<?= esc(old('hire_date', $employee['hire_date'] ?? '')) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Status *</label>
                    <?php $st = old('status', $employee['status'] ?? 'Active'); ?>
                    <select name="status" class="form-select" required>
                        <option value="Active" <?= $st === 'Active' ? 'selected' : '' ?>>Active</option>
                        <option value="Inactive" <?= $st === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Address</label>
                <textarea name="address" class="form-control" rows="3"><?= esc(old('address', $employee['address'] ?? '')) ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-emerald px-4">Save Employee</button>
                <a href="<?= base_url('admin/employees') ?>" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
