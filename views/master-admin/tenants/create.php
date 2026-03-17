<?php ob_start(); ?>

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?= BASE_URL ?>/admin/tenants" class="btn btn-sm btn-light">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Create New Brand</h4>
        <p class="text-muted small mb-0">Each brand gets its own storefront URL and theme</p>
    </div>
</div>

<form action="<?= BASE_URL ?>/admin/tenants/store" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

    <div class="row g-4">
        <!-- Left: Brand details -->
        <div class="col-lg-8">

            <div class="page-card mb-4">
                <div class="page-card-header"><h6 class="fw-semibold mb-0">Brand Information</h6></div>
                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                Brand Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="brand_name" class="form-control"
                                   id="brandNameInput"
                                   value="<?= htmlspecialchars($_POST['brand_name'] ?? '') ?>"
                                   placeholder="e.g. Luxe Fabrics" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">
                                URL Slug <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text text-muted" style="font-size:.8rem">
                                    /garments-platform/
                                </span>
                                <input type="text" name="slug" class="form-control"
                                       id="slugInput"
                                       value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>"
                                       placeholder="luxe-fabrics"
                                       pattern="[a-z0-9-]+" required>
                            </div>
                            <div class="form-text">
                                Storefront:
                                <code>localhost/garments-platform/<span id="slugPreview">your-slug</span></code>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Live Domain (optional)</label>
                            <input type="text" name="domain" class="form-control"
                                   value="<?= htmlspecialchars($_POST['domain'] ?? '') ?>"
                                   placeholder="luxefabrics.com">
                            <div class="form-text">For production — leave blank on XAMPP</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Tagline</label>
                            <input type="text" name="tagline" class="form-control"
                                   value="<?= htmlspecialchars($_POST['tagline'] ?? '') ?>"
                                   placeholder="Premium fashion for everyone">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" class="form-control" rows="2"
                                      placeholder="About this brand…"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Contact Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   placeholder="hello@brand.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                                   placeholder="+91 98765 43210">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Brand Admin Account -->
            <div class="page-card">
                <div class="page-card-header">
                    <h6 class="fw-semibold mb-0">Brand Admin Account</h6>
                    <span class="badge bg-light text-muted">Optional</span>
                </div>
                <div class="p-4">
                    <p class="text-muted small mb-3">
                        This person can log in to manage their brand's products and orders.
                    </p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Name</label>
                            <input type="text" name="admin_name" class="form-control"
                                   value="<?= htmlspecialchars($_POST['admin_name'] ?? '') ?>"
                                   placeholder="Brand Manager">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Email</label>
                            <input type="email" name="admin_email" class="form-control"
                                   value="<?= htmlspecialchars($_POST['admin_email'] ?? '') ?>"
                                   placeholder="admin@brand.com">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Password</label>
                            <input type="password" name="admin_password" class="form-control"
                                   placeholder="Min 8 characters">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Logo & settings -->
        <div class="col-lg-4">
            <div class="page-card mb-4">
                <div class="page-card-header"><h6 class="fw-semibold mb-0">Brand Logo</h6></div>
                <div class="p-4 text-center">
                    <div id="logoPreviewWrapper" class="mb-3 d-none">
                        <img id="logoPreview" src="" alt=""
                             class="img-thumbnail" style="max-height:100px">
                    </div>
                    <input type="file" name="logo" id="logoInput"
                           class="form-control" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">PNG, JPG, WEBP — max 2MB</div>
                </div>
            </div>

            <div class="page-card mb-4">
                <div class="page-card-header"><h6 class="fw-semibold mb-0">Settings</h6></div>
                <div class="p-4">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Plan</label>
                        <select name="plan" class="form-select">
                            <option value="basic"      selected>Basic</option>
                            <option value="pro">Pro</option>
                            <option value="enterprise">Enterprise</option>
                        </select>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox"
                               name="is_active" id="isActive" checked>
                        <label class="form-check-label" for="isActive">
                            Active (live immediately)
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-check-lg me-2"></i>Create Brand
            </button>
            <a href="<?= BASE_URL ?>/admin/tenants" class="btn btn-light w-100 mt-2">
                Cancel
            </a>
        </div>
    </div>
</form>

<script>
// Auto-generate slug
document.getElementById('brandNameInput').addEventListener('input', function () {
    const slug = this.value.toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');
    document.getElementById('slugInput').value   = slug;
    document.getElementById('slugPreview').textContent = slug || 'your-slug';
});
document.getElementById('slugInput').addEventListener('input', function () {
    document.getElementById('slugPreview').textContent = this.value || 'your-slug';
});

// Logo preview
document.getElementById('logoInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('logoPreview').src = e.target.result;
        document.getElementById('logoPreviewWrapper').classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/master-admin.php';
?>
