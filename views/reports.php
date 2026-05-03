<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/Order.php';

$orderObj = new Order();
$orders   = $orderObj->getAllWithDetails();

// Compute stats
$totalQty   = array_sum(array_column($orders, 'quantity'));
$uniqueCust = count(array_unique(array_column($orders, 'customer_name')));

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header fade-up">
    <h1 class="page-title">Reports &amp; <span>Analytics</span></h1>
    <div class="page-subtitle">Full relationship view using SQL JOIN across orders, customers, and users</div>
</div>

<!-- Stat row -->
<div class="row g-3 mb-4">
    <div class="col-sm-4 fade-up fade-up-1">
        <div class="stat-card">
            <i class="bi bi-receipt stat-icon"></i>
            <div class="stat-num"><?= count($orders) ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
    </div>
    <div class="col-sm-4 fade-up fade-up-2">
        <div class="stat-card">
            <i class="bi bi-box-seam stat-icon"></i>
            <div class="stat-num"><?= $totalQty ?></div>
            <div class="stat-label">Units Ordered</div>
        </div>
    </div>
    <div class="col-sm-4 fade-up fade-up-3">
        <div class="stat-card">
            <i class="bi bi-people stat-icon"></i>
            <div class="stat-num"><?= $uniqueCust ?></div>
            <div class="stat-label">Active Customers</div>
        </div>
    </div>
</div>

<!-- Full Report Table -->
<div class="oms-table-wrap fade-up fade-up-3">
    <table class="table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer Name</th>
                <th>Contact</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Created By</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="7" class="table-empty">No data to display. Orders will appear here once created.</td></tr>
            <?php else: foreach ($orders as $o): ?>
            <tr>
                <td><span class="badge-id">#<?= $o['id'] ?></span></td>
                <td style="font-weight:600;"><?= htmlspecialchars($o['customer_name']) ?></td>
                <td style="font-family:var(--font-mono);font-size:.78rem;color:var(--text-muted);">
                    <?= htmlspecialchars($o['customer_contact']) ?>
                </td>
                <td><span class="badge-product"><?= htmlspecialchars($o['product_name']) ?></span></td>
                <td><span class="badge-qty">×<?= $o['quantity'] ?></span></td>
                <td style="font-size:.82rem;color:var(--text-muted);"><?= htmlspecialchars($o['created_by']) ?></td>
                <td style="font-family:var(--font-mono);font-size:.75rem;color:var(--text-muted);">
                    <?= date('M j, Y g:i A', strtotime($o['order_date'])) ?>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
