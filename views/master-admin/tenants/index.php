<?php ob_start(); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">All Brands</h4>
        <p class="text-muted small mb-0"><?= count($tenants) ?> brand(s) registered</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/tenants/create" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Brand
    </a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Brand</th>
                    <th>Database</th>
                    <th>Live Domain</th>
                    <th>Theme</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tenants)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        No brands yet. <a href="<?= BASE_URL ?>/admin/tenants/create">Create your first brand</a>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($tenants as $i => $t): ?>
                <tr>
                    <td class="text-muted small"><?= $i + 1 ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if (!empty($t['logo'])): ?>
                                <img src="<?= BASE_URL ?>/public/images/logos/<?= htmlspecialchars($t['logo']) ?>"
                                     width="36" height="36" class="rounded" style="object-fit:cover" alt="">
                            <?php else: ?>
                                <div class="rounded d-flex align-items-center justify-content-center fw-bold"
                                     style="width:36px;height:36px;flex-shrink:0;font-size:.8rem;
                                            background:<?= htmlspecialchars($t['primary_color'] ?? '#667eea') ?>;color:#fff">
                                    <?= strtoupper(substr($t['brand_name'], 0, 2)) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <div class="fw-semibold"><?= htmlspecialchars($t['brand_name']) ?></div>
                                <code class="small text-muted"><?= htmlspecialchars($t['slug']) ?></code>
                            </div>
                        </div>
                    </td>
                    <td><code class="small text-muted"><?= htmlspecialchars($t['db_name'] ?? '—') ?></code></td>
                    <td class="small text-muted"><?= !empty($t['domain']) ? htmlspecialchars($t['domain']) : '—' ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <?php if (!empty($t['primary_color'])): ?>
                                <span class="colour-swatch" style="background:<?= htmlspecialchars($t['primary_color']) ?>"></span>
                                <span class="colour-swatch" style="background:<?= htmlspecialchars($t['accent_color'] ?? '#dc3545') ?>"></span>
                            <?php else: ?>
                                <span class="text-muted small">Default</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark text-capitalize"><?= htmlspecialchars($t['plan']) ?></span></td>
                    <td>
                        <?php if ($t['is_active']): ?>
                            <span class="badge bg-success-subtle text-success">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger-subtle text-danger">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="<?= BASE_URL ?>/admin/tenants/<?= $t['id'] ?>/theme" class="btn btn-sm btn-outline-primary" title="Theme"><i class="bi bi-palette"></i></a>
                            <a href="<?= BASE_URL ?>/admin/tenants/<?= $t['id'] ?>/edit" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?= BASE_URL ?>/admin/tenants/<?= $t['id'] ?>/toggle" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                <button class="btn btn-sm btn-outline-<?= $t['is_active'] ? 'warning' : 'success' ?>">
                                    <i class="bi bi-<?= $t['is_active'] ? 'pause-circle' : 'play-circle' ?>"></i>
                                </button>
                            </form>
                            <form method="POST" action="<?= BASE_URL ?>/admin/tenants/<?= $t['id'] ?>/delete" class="d-inline"
                                  onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($t['brand_name'])) ?>?')">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/master-admin.php';
?>