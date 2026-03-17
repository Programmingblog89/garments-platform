<?php ob_start(); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <p class="text-muted small mb-0">Overview of all brands on the platform</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/tenants/create" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Brand
    </a>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Total Brands',   $stats['total_tenants'],  'bi-shop',        '#667eea','rgba(102,126,234,.1)'],
        ['Active Brands',  $stats['active_tenants'], 'bi-check-circle','#48bb78','rgba(72,187,120,.1)'],
    ];
    foreach ($cards as [$label, $value, $icon, $color, $bg]):
    ?>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small"><?= $label ?></span>
                <div class="stat-icon" style="background:<?= $bg ?>;color:<?= $color ?>">
                    <i class="bi <?= $icon ?>"></i>
                </div>
            </div>
            <div class="h3 fw-bold mb-0"><?= number_format($value) ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="page-card">
    <div class="page-card-header">
        <h6 class="fw-semibold mb-0">All Brands</h6>
        <a href="<?= BASE_URL ?>/admin/tenants" class="btn btn-sm btn-outline-primary">Manage All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Brand</th>
                    <th>Database</th>
                    <th>Theme</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tenants)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        No brands yet. <a href="<?= BASE_URL ?>/admin/tenants/create">Create your first brand</a>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($tenants as $t): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if (!empty($t['logo'])): ?>
                                <img src="<?= BASE_URL ?>/public/images/logos/<?= htmlspecialchars($t['logo']) ?>"
                                     width="34" height="34" class="rounded" style="object-fit:cover" alt="">
                            <?php else: ?>
                                <div class="rounded d-flex align-items-center justify-content-center fw-bold"
                                     style="width:34px;height:34px;flex-shrink:0;font-size:.8rem;
                                            background:<?= htmlspecialchars($t['primary_color'] ?? '#667eea') ?>;color:#fff">
                                    <?= strtoupper(substr($t['brand_name'], 0, 2)) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <div class="fw-semibold small"><?= htmlspecialchars($t['brand_name']) ?></div>
                                <code class="text-muted" style="font-size:.7rem">/<?= htmlspecialchars($t['slug']) ?></code>
                            </div>
                        </div>
                    </td>
                    <td>
                        <code class="small text-muted"><?= htmlspecialchars($t['db_name'] ?? '—') ?></code>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <?php if (!empty($t['primary_color'])): ?>
                                <span class="colour-swatch" style="background:<?= htmlspecialchars($t['primary_color']) ?>" title="Primary"></span>
                                <span class="colour-swatch" style="background:<?= htmlspecialchars($t['accent_color'] ?? '#dc3545') ?>" title="Accent"></span>
                            <?php else: ?>
                                <span class="text-muted small">Default</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <?php if ($t['is_active']): ?>
                            <span class="badge bg-success-subtle text-success">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger-subtle text-danger">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?= BASE_URL ?>/admin/tenants/<?= $t['id'] ?>/theme"
                               class="btn btn-sm btn-outline-primary" title="Theme">
                                <i class="bi bi-palette"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/admin/tenants/<?= $t['id'] ?>/edit"
                               class="btn btn-sm btn-outline-secondary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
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