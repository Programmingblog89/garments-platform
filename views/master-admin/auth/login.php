<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Admin — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#0f1117; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .login-card { background:#1a1f2e; border:1px solid rgba(255,255,255,.08); border-radius:16px; padding:2.5rem; width:100%; max-width:420px; }
        .login-card h4 { color:#fff; font-weight:700; }
        .sub { color:#718096; font-size:.875rem; }
        .form-control { background:#0f1117; border-color:rgba(255,255,255,.1); color:#fff; }
        .form-control:focus { background:#0f1117; border-color:#667eea; color:#fff; box-shadow:0 0 0 3px rgba(102,126,234,.2); }
        .form-label { color:#a0aec0; font-size:.875rem; }
        .btn-login { background:linear-gradient(135deg,#667eea,#764ba2); border:none; color:#fff; font-weight:600; }
        .btn-login:hover { opacity:.9; color:#fff; }
        .brand-icon { font-size:2.5rem; background:linear-gradient(135deg,#667eea,#764ba2); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <i class="bi bi-gem brand-icon"></i>
        <h4 class="mt-2">Garments Platform</h4>
        <p class="sub">Master Admin Panel</p>
    </div>

    <?php if (!empty($flash['error'])): ?>
        <div class="alert alert-danger py-2 small mb-3"><?= htmlspecialchars($flash['error']) ?></div>
    <?php endif; ?>
    <?php if (!empty($flash['success'])): ?>
        <div class="alert alert-success py-2 small mb-3"><?= htmlspecialchars($flash['success']) ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/admin/login" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="admin@garments.com" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-login w-100 py-2">
            <i class="bi bi-shield-lock me-2"></i>Login to Master Admin
        </button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>