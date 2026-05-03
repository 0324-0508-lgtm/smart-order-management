<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/Customer.php';

$customerObj = new Customer();
$customers   = $customerObj->read();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-end fade-up">
    <div>
        <h1 class="page-title">Customer <span>Management</span></h1>
        <div class="page-subtitle"><?= count($customers) ?> total customers registered</div>
    </div>
    <button class="btn btn-oms btn-oms-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-person-plus"></i> Add Customer
    </button>
</div>

<div class="oms-table-wrap fade-up fade-up-1">
    <table class="table">
        <thead>
            <tr>
                <th>#ID</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Registered</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($customers)): ?>
                <tr><td colspan="6" class="table-empty">No customers yet. Add your first customer.</td></tr>
            <?php else: foreach ($customers as $c): ?>
            <tr>
                <td><span class="badge-id"><?= $c['id'] ?></span></td>
                <td style="font-weight:600;color:#f5c842;"><?= htmlspecialchars($c['name']) ?></td>
                <td style="font-weight:600;color:#f5c842;"><?= htmlspecialchars($c['contact']) ?></td>
                <td style="color:var(--text-muted);font-size:.83rem;"><?= htmlspecialchars($c['address']) ?></td>
                <td style="font-family:var(--font-mono);font-size:.75rem;color:var(--text-muted);">
                    <?= date('M j, Y', strtotime($c['created_at'])) ?>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <button class="btn btn-oms btn-oms-edit"
                            data-bs-toggle="modal" data-bs-target="#editModal"
                            data-edit-customer
                            data-edit-id="<?= $c['id'] ?>"
                            data-edit-name="<?= htmlspecialchars($c['name']) ?>"
                            data-edit-contact="<?= htmlspecialchars($c['contact']) ?>"
                            data-edit-address="<?= htmlspecialchars($c['address']) ?>">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <a href="../controllers/CustomerController.php?action=delete&id=<?= $c['id'] ?>"
                           class="btn btn-oms btn-oms-danger" data-confirm-delete>
                            <i class="bi bi-trash3"></i> Delete
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2" style="color:var(--accent);"></i>Add New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="../controllers/CustomerController.php" method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="Juan dela Cruz" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number *</label>
                        <input type="text" name="contact" class="form-control" placeholder="09xx-xxx-xxxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" placeholder="City, Province">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-oms btn-oms-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-oms btn-oms-primary">
                        <i class="bi bi-check2"></i> Save Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2" style="color:var(--info);"></i>Edit Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="../controllers/CustomerController.php" method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number *</label>
                        <input type="text" name="contact" id="edit_contact" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" id="edit_address" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-oms btn-oms-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-oms btn-oms-primary">
                        <i class="bi bi-check2"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
