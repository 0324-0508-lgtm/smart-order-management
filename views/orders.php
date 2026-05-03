<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/Order.php';
require_once __DIR__ . '/../classes/Customer.php';

$orderObj    = new Order();
$customerObj = new Customer();

$orders    = $orderObj->getAllWithDetails();
$customers = $customerObj->read();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-end fade-up">
    <div>
        <h1 class="page-title">Order <span>Management</span></h1>
        <div class="page-subtitle"><?= count($orders) ?> orders on record</div>
    </div>
    <button class="btn btn-oms btn-oms-primary" data-bs-toggle="modal" data-bs-target="#createOrderModal">
        <i class="bi bi-plus-lg"></i> New Order
    </button>
</div>

<div class="oms-table-wrap fade-up fade-up-1">
    <table class="table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Contact</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Created By</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="table-empty">No orders yet. Create your first order.</td></tr>
            <?php else: foreach ($orders as $o): ?>
            <tr>
                <td><span class="badge-id">#<?= $o['id'] ?></span></td>
                <td style="font-weight:600;"><?= htmlspecialchars($o['customer_name']) ?></td>
                <td style="font-family:var(--font-mono);font-size:.78rem;color:var(--text-muted);">
                    <?= htmlspecialchars($o['customer_contact']) ?>
                </td>
                <td><span class="badge-product"><?= htmlspecialchars($o['product_name']) ?></span></td>
                <td><span class="badge-qty">×<?= $o['quantity'] ?></span></td>
                <td style="color:var(--text-muted);font-size:.82rem;"><?= htmlspecialchars($o['created_by']) ?></td>
                <td style="font-family:var(--font-mono);font-size:.75rem;color:var(--text-muted);">
                    <?= date('M j, Y', strtotime($o['order_date'])) ?>
                </td>
                <td>
                    <a href="../controllers/OrderController.php?action=delete&id=<?= $o['id'] ?>"
                       class="btn btn-oms btn-oms-danger" data-confirm-delete>
                        <i class="bi bi-trash3"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Create Order Modal -->
<div class="modal fade" id="createOrderModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-bag-plus me-2" style="color:var(--accent);"></i>Create New Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="../controllers/OrderController.php" method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Customer *</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">— Select Customer —</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Name *</label>
                        <input type="text" name="product_name" class="form-control" placeholder="e.g. Laptop, Phone Case…" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity *</label>
                        <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                    </div>
                    <p style="font-family:var(--font-mono);font-size:.7rem;color:var(--text-muted);">
                        <i class="bi bi-info-circle"></i>
                        Order will be saved under your account: <strong style="color:var(--accent);"><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-oms btn-oms-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-oms btn-oms-primary">
                        <i class="bi bi-check2"></i> Place Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
