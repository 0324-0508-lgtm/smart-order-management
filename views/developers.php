<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/header.php';

// ── Edit this array with your actual group members ──────────────────────────
$developers = [
    [
        'name'   => 'Trixie May Pontiga',
        'role'   => 'Team Lead / Backend Dev / QA',
        'task'   => 'Testing, About Page, Database Design',
        'emoji'  => '👨‍💻',
    ],
    [
        'name'   => 'Kim Joseph Ballebar',
        'role'   => 'Frontend Developer',
        'task'   => 'UI/UX Design, Bootstrap Layout, CSS Styling, Authentication',
        'emoji'  => '🎨',
    ],
    [
        'name'   => 'Ethel Mae Tenia',
        'role'   => 'Documentation',
        'task'   => 'Project Documentation',
        'emoji'  => '📝',
    ],
];
?>

<div class="page-header fade-up">
    <h1 class="page-title">Meet the <span>Developers</span></h1>
    <div class="page-subtitle">The team behind Smart OMS</div>
</div>

<div class="row g-3 mb-4 justify-content-center">
    <?php foreach ($developers as $i => $dev): ?>
    <div class="col-sm-6 col-lg-3 fade-up fade-up-<?= $i + 1 ?>">
        <div class="dev-card">
            <div class="dev-avatar"><?= $dev['emoji'] ?></div>
            <div class="dev-name"><?= htmlspecialchars($dev['name']) ?></div>
            <div class="dev-role"><?= htmlspecialchars($dev['role']) ?></div>
            <div style="font-size:.77rem;color:var(--text-muted);margin-top:.75rem;line-height:1.5;">
                <?= htmlspecialchars($dev['task']) ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Project info card -->
<div class="oms-card fade-up fade-up-4" style="max-width:640px;margin:0 auto;text-align:center;">
    <div style="font-size:2rem;margin-bottom:.75rem;">⬡</div>
    <h5 style="font-weight:800;letter-spacing:-.03em;">Smart<span style="color:var(--accent);">OMS</span></h5>
    <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:1rem;">
        Built as a course requirement demonstrating Object-Oriented PHP, relational database design,
        SQL JOIN queries, CRUD operations, and secure authentication.
    </p>
    <div style="display:flex;justify-content:center;gap:.75rem;flex-wrap:wrap;">
        <span style="font-family:var(--font-mono);font-size:.7rem;background:var(--bg-elevated);border:1px solid var(--border);padding:.2rem .65rem;border-radius:4px;color:var(--text-muted);">PHP 8+</span>
        <span style="font-family:var(--font-mono);font-size:.7rem;background:var(--bg-elevated);border:1px solid var(--border);padding:.2rem .65rem;border-radius:4px;color:var(--text-muted);">MySQL</span>
        <span style="font-family:var(--font-mono);font-size:.7rem;background:var(--bg-elevated);border:1px solid var(--border);padding:.2rem .65rem;border-radius:4px;color:var(--text-muted);">Bootstrap 5</span>
        <span style="font-family:var(--font-mono);font-size:.7rem;background:var(--bg-elevated);border:1px solid var(--border);padding:.2rem .65rem;border-radius:4px;color:var(--text-muted);">PDO</span>
        <span style="font-family:var(--font-mono);font-size:.7rem;background:var(--bg-elevated);border:1px solid var(--border);padding:.2rem .65rem;border-radius:4px;color:var(--text-muted);">OOP / MVC</span>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
