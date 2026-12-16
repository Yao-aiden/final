<?php
$listName = 'Staffs';
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage and track all your staff members</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Staff Form
                </h5>
                <small class="text-muted">Fill in the details of a staff member </small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>staffcontroller/<?= isset($astaff) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="staff_num" class="form-label">Staff ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_num" id="staff_num" type="text" class="form-control" placeholder="Enter Staff ID" value="<?= htmlspecialchars($astaff['fld_staff_num'] ?? '') ?>" required>
                    <div class="invalid-feedback">
                        Please enter the staff ID.
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="staff_name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_name" id="staff_name" type="text" class="form-control" placeholder="Enter Staff Name" value="<?= htmlspecialchars($astaff['fld_staff_name'] ?? '') ?>" required>
                    <div class="invalid-feedback">
                        Please enter the staff name.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="staff_phone" class="form-label">Phone Number <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_phone" id="staff_phone" type="text" class="form-control" placeholder="Enter Phone Number" value="<?= htmlspecialchars($astaff['fld_staff_phone'] ?? '') ?>" required>
                    <div class="invalid-feedback">
                        Please enter a phone number.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="staff_email" class="form-label">Email Address <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_email" id="staff_email" type="email" class="form-control" placeholder="Enter Email Address" value="<?= htmlspecialchars($astaff['fld_staff_email'] ?? '') ?>" required>
                    <div class="invalid-feedback">
                        Please enter a valid email address.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="staff_password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="staff_password" id="staff_password" autocomplete="new-password" <?= isset($astaff) ? 'placeholder="Leave blank to keep the password"' : 'required' ?>>
                    <div class="invalid-feedback">Please enter a password.</div>
                </div>
                <div class="col-md-6">
                    <label for="staff_role" class="form-label">Role</label>
                    <select class="form-select" id="staff_role" name="staff_role" required>
                        <option>Normal Staff</option>
                        <option <?= ($astaff['fld_staff_role'] ?? '') === 'Admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="<?= isset($astaff) ? 'update' : 'create' ?>" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($astaff) ? 'Update' : 'Create' ?>
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>
        <?php if (isset($astaff)): ?>
                <input type="hidden" name="original_staff_num" value="<?= htmlspecialchars($astaff['fld_staff_num']) ?>">
                <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Staff List
                </h5>
                <small class="text-muted">View and manage all staff members</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($staffs) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover" data-list="<?= $listName ?>">
                <thead class="table-dark">
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>

                        <th>Phone</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($staffs as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['fld_staff_num'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['fld_staff_name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['fld_staff_phone'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['fld_staff_email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['fld_staff_role']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>staffcontroller/edit/<?= rawurlencode($row['fld_staff_num']) ?>" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="<?= BASE_URL ?>staffcontroller/delete/<?= rawurlencode($row['fld_staff_num']) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure to delete?');"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($staffs)): ?>
                    <tr><td colspan="5" class="text-center">No records found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="staffToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('staffToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });
        toast.show();
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
