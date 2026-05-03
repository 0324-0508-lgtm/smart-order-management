<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header fade-up">
    <h1 class="page-title">About <span>Smart OMS</span></h1>
    <div class="page-subtitle">Project overview and technical documentation</div>
</div>

<div class="row g-4">
    <div class="col-lg-7 fade-up fade-up-1">
        <div class="oms-card">
            <h5 style="font-weight:800;letter-spacing:-.03em;margin-bottom:1rem;">
                Project <span style="color:var(--accent);">Description</span>
            </h5>
            <p style="color:var(--text-dim);font-size:.9rem;line-height:1.7;">
                Smart OMS is a web-based <strong style="color:var(--text-primary);">Order Management System</strong>
                built with PHP using Object-Oriented Programming principles. It enables businesses to manage
                their customers and track product orders efficiently through a clean, modern interface.
            </p>
            <p style="color:var(--text-dim);font-size:.9rem;line-height:1.7;">
                The system demonstrates full-stack PHP development including authentication with password hashing,
                relational database design, SQL JOIN queries, and CRUD operations — all organized using the MVC pattern.
            </p>
        </div>

        <div class="oms-card mt-3">
            <h6 style="font-weight:700;margin-bottom:1rem;">Key <span style="color:var(--accent);">Features</span></h6>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
                <div>
                    <div class="feature-label">Secure Authentication</div>
                    <div class="feature-desc">Login system with <code>password_hash()</code> and <code>password_verify()</code>. Session-based protection on all routes.</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-person-lines-fill"></i></div>
                <div>
                    <div class="feature-label">Customer CRUD</div>
                    <div class="feature-desc">Full Create, Read, Update, Delete operations on the customers entity via OOP class methods.</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-bag-check"></i></div>
                <div>
                    <div class="feature-label">Order Tracking</div>
                    <div class="feature-desc">Orders are linked to both a customer and the logged-in user via foreign keys, enabling full traceability.</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-diagram-3"></i></div>
                <div>
                    <div class="feature-label">SQL JOIN Reporting</div>
                    <div class="feature-desc">Reports page demonstrates a 3-table JOIN query combining orders, customers, and users into unified records.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5 fade-up fade-up-2">
        <div class="oms-card mb-3">
            <h6 style="font-weight:700;margin-bottom:1rem;">Tech <span style="color:var(--accent);">Stack</span></h6>
            <?php
            $stack = [
                ['PHP 8+',      'bi-filetype-php',  'Backend language with OOP'],
                ['MySQL',       'bi-database',      '3 relational tables with FK constraints'],
                ['Bootstrap 5', 'bi-bootstrap',     'Responsive UI components'],
                ['PDO',         'bi-hdd-network',   'Secure parameterized queries'],
                ['Sessions',    'bi-key',           'Stateful user authentication'],
            ];
            foreach ($stack as [$name, $icon, $desc]):
            ?>
            <div class="d-flex align-items-center gap-3 py-2" style="border-bottom:1px solid var(--border);">
                <div style="width:36px;height:36px;background:var(--bg-elevated);border:1px solid var(--border);border-radius:7px;display:flex;align-items:center;justify-content:center;color:var(--accent);">
                    <i class="bi <?= $icon ?>"></i>
                </div>
                <div>
                    <div style="font-weight:700;font-size:.88rem;"><?= $name ?></div>
                    <div style="font-size:.75rem;color:var(--text-muted);"><?= $desc ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
