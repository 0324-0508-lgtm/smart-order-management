<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: views/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart OMS — Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --bg-base: #0d0f14;
            --bg-surface: #141720;
            --bg-card: #1a1e2b;
            --bg-elevated: #1f2335;
            --accent: #f5a623;
            --accent-dim: #c47d0e;
            --accent-glow: rgba(245,166,35,.18);
            --text-primary: #e8eaf0;
            --text-muted: #6b7280;
            --text-dim: #9ca3af;
            --border: rgba(255,255,255,.07);
            --border-accent: rgba(245,166,35,.35);
            --danger: #ef4444;
            --success: #22c55e;
            --radius: 10px;
            --font-display: 'Syne', sans-serif;
            --font-mono: 'DM Mono', monospace;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--bg-base);
            color: var(--text-primary);
            font-family: var(--font-display);
            min-height: 100vh;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-base);
            padding: 2rem;
        }

        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
        }

        .login-logo {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -.05em;
            text-align: center;
            margin-bottom: .25rem;
        }

        .login-logo span { color: var(--accent); }

        .login-tagline {
            font-family: var(--font-mono);
            font-size: .7rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-label {
            font-family: var(--font-mono);
            font-size: .72rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: .4rem;
        }

        .form-control {
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            color: var(--text-primary);
            border-radius: 7px;
            padding: .6rem .85rem;
            font-family: var(--font-display);
            font-size: .88rem;
            transition: all .2s;
        }

        .form-control:focus {
            background: var(--bg-elevated);
            border-color: var(--accent);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px var(--accent-glow);
            outline: none;
        }

        .btn-oms {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: .82rem;
            letter-spacing: .04em;
            border-radius: 7px;
            padding: .55rem 1.1rem;
            transition: all .2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            justify-content: center;
        }

        .btn-oms-primary {
            background: var(--accent);
            color: #0d0f14;
        }

        .btn-oms-primary:hover {
            background: #ffb83f;
            color: #0d0f14;
            box-shadow: 0 0 20px var(--accent-glow);
            transform: translateY(-1px);
        }

        .nav-pills .nav-link {
            color: var(--text-muted);
            border-radius: 6px;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: .82rem;
            padding: .6rem;
            text-align: center;
        }

        .nav-pills .nav-link.active {
            background: var(--accent);
            color: #0d0f14;
        }

        .alert {
            border-radius: var(--radius);
            font-size: .88rem;
        }

        .alert-success {
            background: rgba(34,197,94,.12);
            border: 1px solid rgba(34,197,94,.35);
            color: var(--success);
        }

        .alert-danger {
            background: rgba(239,68,68,.12);
            border: 1px solid rgba(239,68,68,.35);
            color: var(--danger);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp .4s ease both; }
    </style>
</head>
<body>

<div class="login-page">
    <div class="login-card fade-up">

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="login-logo">Smart<span>OMS</span></div>
        <div class="login-tagline">Order Management System</div>

        <!-- Tab nav -->
        <ul class="nav nav-pills mb-4" id="authTab" role="tablist" style="background:var(--bg-elevated);border-radius:8px;padding:4px;gap:4px;">
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link active w-100" id="login-tab" data-bs-toggle="pill" data-bs-target="#login-pane" type="button">
                    Sign In
                </button>
            </li>
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link w-100" id="reg-tab" data-bs-toggle="pill" data-bs-target="#reg-pane" type="button">
                    Register
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Login -->
            <div class="tab-pane fade show active" id="login-pane">
                <form action="controllers/AuthController.php" method="POST">
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn-oms btn-oms-primary w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </button>
                </form>
            </div>

            <!-- Register -->
            <div class="tab-pane fade" id="reg-pane">
                <form action="controllers/AuthController.php" method="POST">
                    <input type="hidden" name="action" value="register">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Juan dela Cruz" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required minlength="8">
                    </div>
                    <button type="submit" class="btn-oms btn-oms-primary w-100">
                        <i class="bi bi-person-plus"></i> Create Account
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center mt-4" style="font-family:var(--font-mono);font-size:.65rem;color:var(--text-muted);letter-spacing:.06em;">
            DEFAULT DEMO &nbsp;·&nbsp; admin@oms.com &nbsp;/&nbsp; password123
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
