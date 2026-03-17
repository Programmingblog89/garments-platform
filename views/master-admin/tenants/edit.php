<?php ob_start(); ?>

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?= BASE_URL ?>/admin/tenants" class="btn btn-sm btn-light">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Edit: <?= htmlspecialchars($tenant['brand_name']) ?></h4>
        <p class="text-muted small mb-0">Update brand details</p>
    </div>
    <div class="ms-auto">
        <a href="<?= BASE_URL ?>/admin/tenants/<?= $tenant['id'] ?>/theme"
           class="btn btn-sm btn-outline-primary">
            <i class="bi bi-palette me-1"></i>Theme Editor
        </a>
    </div>
</div>

<form action="<?= BASE_URL ?>/admin/tenants/<?= $tenant['id'] ?>/update"
      method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="page-card mb-4">
                <div class="page-card-header"><h6 class="fw-semibold mb-0">Brand Information</h6></div>
                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Brand Name *</label>
                            <input type="text" name="brand_name" class="form-control"
                                   value="<?= htmlspecialchars($_POST['brand_name'] ?? $tenant['brand_name']) ?>"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">URL Slug *</label>
                            <div class="input-group">
                                <span class="input-group-text text-muted" style="font-size:.8rem">
                                    /garments-platform/
                                </span>
                                <input type="text" name="slug" class="form-control"
                                       value="<?= htmlspecialchars($_POST['slug'] ?? $tenant['slug']) ?>"
                                       pattern="[a-z0-9-]+" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Live Domain</label>
                            <input type="text" name="domain" class="form-control"
                                   value="<?= htmlspecialchars($_POST['domain'] ?? $tenant['domain'] ?? '') ?>"
                                   placeholder="brandname.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Tagline</label>
                            <input type="text" name="tagline" class="form-control"
                                   value="<?= htmlspecialchars($_POST['tagline'] ?? $tenant['tagline'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($_POST['description'] ?? $tenant['description'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Contact Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($_POST['email'] ?? $tenant['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?= htmlspecialchars($_POST['phone'] ?? $tenant['phone'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="page-card mb-4">
                <div class="page-card-header"><h6 class="fw-semibold mb-0">Logo</h6></div>
                <div class="p-4 text-center">
                    <?php if (!empty($tenant['logo'])): ?>
                        <img src="<?= BASE_URL ?>/public/images/logos/<?= htmlspecialchars($tenant['logo']) ?>"
                             alt="Logo" class="img-thumbnail mb-3" style="max-height:80px">
                        <p class="text-muted small">Upload new to replace</p>
                    <?php endif; ?>
                    <input type="file" name="logo" class="form-control"
                           accept="image/jpeg,image/png,image/webp">
                </div>
            </div>

            <div class="page-card mb-4">
                <div class="page-card-header"><h6 class="fw-semibold mb-0">Settings</h6></div>
                <div class="p-4">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Plan</label>
                        <select name="plan" class="form-select">
                            <?php foreach (['basic','pro','enterprise'] as $p): ?>
                            <option value="<?= $p ?>"
                                <?= ($tenant['plan'] ?? 'basic') === $p ? 'selected' : '' ?>>
                                <?= ucfirst($p) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox"
                               name="is_active" id="isActive"
                               <?= $tenant['is_active'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-check-lg me-2"></i>Update Brand
            </button>
            <a href="<?= BASE_URL ?>/admin/tenants" class="btn btn-light w-100 mt-2">Cancel</a>
        </div>
    </div>
</form>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/master-admin.php';
?>
