<?php ob_start(); ?>

<div class="container py-5" style="max-width:440px">
    <div class="p-4 rounded shadow-sm"
         style="background:var(--color-surface);border:1px solid var(--color-border)">
        <h4 class="fw-bold mb-1 text-center">Welcome Back</h4>
        <p class="text-center mb-4 small" style="color:var(--color-text-muted)">
            Login to <?= htmlspecialchars($tenant['brand_name']) ?>
        </p>

        <form action="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

            <div class="mb-3">
                <label class="form-label small fw-medium">Email address</label>
                <input type="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="you@example.com" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-medium">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-brand-primary w-100 py-2">
                Login
            </button>
        </form>

        <p class="text-center mt-4 small" style="color:var(--color-text-muted)">
            Don't have an account?
            <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/register"
               style="color:var(--color-primary)">Create one</a>
        </p>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/brand.php';
?>
