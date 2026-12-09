<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Employee Management</h3>
        <p class="text-muted small mb-0">Kelola data karyawan ShopEase menggunakan `EmployeeModel`.</p>
    </div>
    <a href="<?= base_url('admin/employees/create') ?>" class="btn btn-emerald">
        <i class="bi bi-plus-lg me-1"></i> Add Employee
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No.</th>
                        <th>Employee</th>
                        <th>Contact</th>
                        <th>Position</th>
                        <th>Hire Date</th>
                        <th>Status</th>
                        <th width="150" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No employee data yet. Click Add Employee to create the first record.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($employees as $i => $e): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($e['name']) ?></div>
                                    <div class="small text-muted"><?= esc($e['employee_code']) ?></div>
                                </td>
                                <td class="small">
                                    <div><?= esc($e['email']) ?></div>
                                    <div class="text-muted"><?= esc($e['phone'] ?: '-') ?></div>
                                </td>
                                <td><?= esc($e['position']) ?></td>
                                <td class="small"><?= esc($e['hire_date'] ?: '-') ?></td>
                                <td>
                                    <span class="badge <?= $e['status'] === 'Active' ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= esc($e['status']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/employees/edit/' . $e['id']) ?>" class="btn btn-sm btn-warning text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('admin/employees/delete/' . $e['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus karyawan ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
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
