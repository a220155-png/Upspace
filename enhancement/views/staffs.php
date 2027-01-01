<?php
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
                    <i class="bi bi-person-badge text-primary me-2"></i>
                    Staff Form
                </h5>
                <small class="text-muted">Fill in the details of a staff members</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>staffcontroller/<?= isset($astaff) ? 'update' : 'save' ?>" method="post"
            class="needs-validation" novalidate>
            <?php if (isset($astaff)): ?>
                <input type="hidden" name="original_staff_num"
                    value="<?php echo htmlspecialchars($astaff['fld_staff_num']); ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="staff_num" class="form-label">Staff ID <span class="text-danger"
                        aria-hidden="true">*</span></label>
                    <input name="staff_num" id="staff_num" type="text" class="form-control" placeholder="Enter Staff ID"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_num']) : '' ?>"
                        <?= isset($astaff) ? 'readonly' : '' ?> required>
                    <div class="invalid-feedback">Please enter the staff ID.</div>
                </div>
                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger"
                        aria-hidden="true">*</span></label>
                    <input name="staff_name" id="staff_name" type="text" class="form-control"
                        placeholder="Enter Staff Name"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_name']) : '' ?>" required>
                    <div class="invalid-feedback">Please enter a name.</div>
                </div>
                <div class="col-md-3">
                    <label for="phone" class="form-label">Phone <span class="text-danger"
                        aria-hidden="true">*</span></label>
                    <input name="staff_phone" id="staff_phone" type="text" class="form-control"
                        placeholder="Enter Phone Number"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_phone']) : '' ?>" required>
                    <div class="invalid-feedback">Please enter a phone number.</div>
                </div>

                <div class="col-md-3">
                    <label for="email" class="form-label">Email <span class="text-danger"
                        aria-hidden="true">*</span></label>
                    <input name="staff_email" id="staff_email" type="email" class="form-control"
                        placeholder="Enter Email Address"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_email']) : '' ?>" required>
                    <div class="invalid-feedback">Please enter an email address.</div>
                </div>

                <div class="col-md-4">
                    <label for="staff_password" class="form-label">
                        Password
                        <?php if (!isset($astaff)): ?>
                            <span class="text-danger" aria-hidden="true">*</span>
                        <?php endif; ?>
                    </label>

                    <input name="staff_password" id="staff_password" type="password" class="form-control"
                        placeholder="<?= isset($astaff)
                            ? 'Leave blank to keep current password'
                            : 'Enter Password' ?>" <?= !isset($astaff) ? 'required' : '' ?>>

                    <div class="invalid-feedback">
                        Please enter a password.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="staff_role" class="form-label">
                        Staff Role <span class="text-danger" aria-hidden="true">*</span>
                    </label>

                    <?php
                    $currentRole = $astaff['fld_staff_role'] ?? '';
                    ?>

                    <select name="staff_role" id="staff_role" class="form-select" required>
                        <option value="">Select Role</option>

                        <?php foreach (['Admin', 'Normal Staff'] as $role): ?>
                            <option value="<?= $role ?>" <?= ($role === $currentRole) ? 'selected' : '' ?>>
                            <?= $role ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <div class="invalid-feedback">
                        Please select a role.
                    </div>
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
                <span class="badge bg-success">Total: <?= count($astaffs) ?> staffs</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table id="staffTable" class="table table-striped table-hover" style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th class="text-start">Staff ID</th>
                        <th class="text-start">Name</th>
                        <th class="text-start">Phone</th>
                        <th class="text-start">Email</th>
                        <th class="text-start">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($astaffs)): ?>
                        <?php foreach ($astaffs as $staff): ?>
                            <tr>
                                <td class="text-start"><?= htmlspecialchars($staff['fld_staff_num']) ?></td>
                                <td class="text-start"><?= htmlspecialchars($staff['fld_staff_name']) ?></td>
                                <td class="text-start"><?= htmlspecialchars($staff['fld_staff_phone']) ?></td>
                                <td class="text-start"><?= htmlspecialchars($staff['fld_staff_email']) ?></td>
                                <td class="text-start">
                                    <a
                                        href="<?= BASE_URL ?>staffcontroller/edit/<?= htmlspecialchars($staff['fld_staff_num']) ?>"
                                        class="btn btn-sm btn-warning me-1"><i class="bi bi-pencil"></i></a>
                                    <a
                                        href="<?= BASE_URL ?>staffcontroller/delete/<?= htmlspecialchars($staff['fld_staff_num']) ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this staff member?');"><i
                                            class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($flash)): ?>
            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                <div id="productToast"
                    class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0"
                    role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="bi bi-check-circle-fill me-2"></i>
            <?= htmlspecialchars($flash['message']) ?>
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                            aria-label="Close"></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toastEl = document.getElementById('productToast');
                if (toastEl) {
                    const toast = new bootstrap.Toast(toastEl, {
                        autohide: true,
                        delay: 4000
                    });
                    toast.show();
                }
            });
        </script>

    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>