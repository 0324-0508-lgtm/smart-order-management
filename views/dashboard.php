<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Customer.php';
require_once __DIR__ . '/../classes/Order.php';

$userObj     = new User();
$customerObj = new Customer();
$orderObj    = new Order();

$userCount     = $userObj->count();
$customerCount = $customerObj->count();
$orderCount    = $orderObj->count();
$recentOrders  = $orderObj->recentOrders(6);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-end fade-up">
    <div>
        <h1 class="page-title">Dashboard <span>Overview</span></h1>
        <div class="page-subtitle">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?> — <?= date('l, F j, Y') ?></div>
    </div>
</div>

<!-- Stat cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-4 fade-up fade-up-1">
        <div class="stat-card">
            <i class="bi bi-people-fill stat-icon"></i>
            <div class="stat-num"><?= $userCount ?></div>
            <div class="stat-label">System Users</div>
        </div>
    </div>
    <div class="col-sm-4 fade-up fade-up-2">
        <div class="stat-card">
            <i class="bi bi-person-vcard-fill stat-icon"></i>
            <div class="stat-num"><?= $customerCount ?></div>
            <div class="stat-label">Customers</div>
        </div>
    </div>
    <div class="col-sm-4 fade-up fade-up-3">
        <div class="stat-card">
            <i class="bi bi-bag-fill stat-icon"></i>
            <div class="stat-num"><?= $orderCount ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
    </div>
</div>

<!-- Recent orders table -->
<div class="oms-card fade-up fade-up-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="m-0" style="font-weight:700;letter-spacing:-.02em;">Recent Orders</h6>
        <a href="orders.php" class="btn btn-oms btn-oms-outline" style="font-size:.75rem;padding:.3rem .75rem;">
            View All <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="oms-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Staff</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                    <tr><td colspan="6" class="table-empty">No orders yet. Create your first order →</td></tr>
                <?php else: foreach ($recentOrders as $row): ?>
                <tr>
                    <td><span class="badge-id">#<?= $row['id'] ?></span></td>
                    <td><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td><span class="badge-product"><?= htmlspecialchars($row['product_name']) ?></span></td>
                    <td><span class="badge-qty">×<?= $row['quantity'] ?></span></td>
                    <td style="color:var(--text-muted);font-size:.82rem;"><?= htmlspecialchars($row['created_by']) ?></td>
                    <td style="font-family:var(--font-mono);font-size:.75rem;color:var(--text-muted);">
                        <?= date('M j, Y', strtotime($row['order_date'])) ?>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
