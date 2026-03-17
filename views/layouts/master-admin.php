<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Master Admin') ?> — Garments Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --sidebar-width:260px; --sidebar-bg:#1a1f2e; --sidebar-text:#a0aec0; --sidebar-active:#667eea; }
        body { background:#f0f2f5; font-family:'Segoe UI',sans-serif; margin:0; }
        #sidebar { position:fixed; top:0; left:0; bottom:0; width:var(--sidebar-width); background:var(--sidebar-bg); overflow-y:auto; z-index:100; }
        .sidebar-brand { padding:1.25rem 1.5rem; border-bottom:1px solid rgba(255,255,255,.08); }
        .sidebar-brand h5 { color:#fff; margin:0; font-weight:700; font-size:.95rem; }
        .sidebar-brand small { color:var(--sidebar-text); font-size:.72rem; }
        .nav-section-label { padding:.6rem 1.5rem .2rem; font-size:.65rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:#4a5568; }
        .sidebar-nav .nav-link { color:var(--sidebar-text); padding:.55rem 1.5rem; display:flex; align-items:center; gap:.65rem; font-size:.855rem; border-radius:0; transition:all .15s; border-left:3px solid transparent; }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active { color:#fff; background:rgba(102,126,234,.15); border-left-color:var(--sidebar-active); }
        .sidebar-nav .nav-link i { font-size:1rem; width:1.1rem; text-align:center; }
        #main { margin-left:var(--sidebar-width); min-height:100vh; display:flex; flex-direction:column; }
        #topbar { height:60px; background:#fff; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; padding:0 1.5rem; position:sticky; top:0; z-index:99; }
        .content-area { padding:1.75rem; flex:1; }
        .stat-card { background:#fff; border-radius:12px; padding:1.5rem; border:1px solid #e2e8f0; }
        .stat-card .stat-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
        .page-card { background:#fff; border-radius:12px; border:1px solid #e2e8f0; overflow:hidden; }
        .page-card-header { padding:1rem 1.5rem; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between; }
        .table th { font-size:.78rem; text-transform:uppercase; letter-spacing:.05em; color:#64748b; font-weight:600; }
        .colour-swatch { display:inline-block; width:20px; height:20px; border-radius:4px; border:1px solid rgba(0,0,0,.1); vertical-align:middle; }
    </style>
</head>
<body>
<nav id="sidebar">
    <div class="sidebar-brand">
        <h5><i class="bi bi-gem me-2"></i>Garments Platform</h5>
        <small>Master Admin Panel</small>
    </div>
    <ul class="sidebar-nav nav flex-column mt-2 pb-4">
        <li class="nav-section-label">Overview</li>
        <li class="nav-item">
            <a href="<?= BASE_URL ?>/admin/dashboard"
               class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/admin/dashboard') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-section-label mt-2">Brands</li>
        <li class="nav-item">
            <a href="<?= BASE_URL ?>/admin/tenants"
               class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/admin/tenants') ? 'active' : '' ?>">
                <i class="bi bi-shop"></i> All Brands
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= BASE_URL ?>/admin/tenants/create" class="nav-link">
                <i class="bi bi-plus-circle"></i> Add New Brand
            </a>
        </li>
        <li class="nav-section-label mt-2">Account</li>
        <li class="nav-item">
            <a href="<?= BASE_URL ?>/admin/logout" class="nav-link" style="color:#fc8181">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </li>
    </ul>
</nav>

<div id="main">
    <div id="topbar">
        <span class="text-muted small me-auto">
            <i class="bi bi-circle-fill text-success me-1" style="font-size:.45rem"></i>
            <?= htmlspecialchars($admin['name'] ?? 'Admin') ?>
        </span>
        <span class="badge bg-primary-subtle text-primary">Super Admin</span>
    </div>
    <div class="content-area">
        <?php if (!empty($flash['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i><?= $flash['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (!empty($flash['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i><?= $flash['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?= $content ?? '' ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>