<?php ob_start(); ?>

<div class="container py-5" style="max-width:680px">
    <div class="text-center mb-5">
        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
             style="width:72px;height:72px;background:rgba(72,187,120,.12)">
            <i class="bi bi-check-lg fs-2 text-success"></i>
        </div>
        <h3 class="fw-bold mb-1">Order Placed Successfully!</h3>
        <p style="color:var(--color-text-muted)">
            Thank you! We'll notify you once your order is shipped.
        </p>
        <div class="badge fs-6 px-4 py-2 mt-1"
             style="background:var(--color-surface);color:var(--color-primary);
                    border:1px solid var(--color-border)">
            Order # <?= htmlspecialchars($order['order_number']) ?>
        </div>
    </div>

    <!-- Order info -->
    <div class="rounded p-4 mb-4"
         style="background:var(--color-surface);border:1px solid var(--color-border)">

        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="small" style="color:var(--color-text-muted)">Date</div>
                <div class="fw-semibold"><?= date('d M Y', strtotime($order['created_at'])) ?></div>
            </div>
            <div class="col-6">
                <div class="small" style="color:var(--color-text-muted)">Payment</div>
                <div class="fw-semibold text-capitalize">
                    <?= htmlspecialchars(str_replace('_', ' ', $order['payment_method'] ?? 'COD')) ?>
                </div>
            </div>
            <div class="col-6">
                <div class="small" style="color:var(--color-text-muted)">Status</div>
                <span class="badge bg-warning-subtle text-warning">Pending</span>
            </div>
            <div class="col-6">
                <div class="small" style="color:var(--color-text-muted)">Total</div>
                <div class="fw-bold fs-5" style="color:var(--color-primary)">
                    <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                    <?= number_format($order['total'], 2) ?>
                </div>
            </div>
        </div>

        <!-- Shipping address -->
        <div class="mb-4 pb-4" style="border-bottom:1px solid var(--color-border)">
            <div class="small fw-semibold mb-1" style="color:var(--color-text-muted)">
                SHIPPING TO
            </div>
            <div class="fw-semibold"><?= htmlspecialchars($order['shipping_name'] ?? '') ?></div>
            <div class="small" style="color:var(--color-text-muted)">
                <?= htmlspecialchars($order['shipping_address'] ?? '') ?><br>
                <?= htmlspecialchars($order['shipping_city'] ?? '') ?>,
                <?= htmlspecialchars($order['shipping_state'] ?? '') ?> —
                <?= htmlspecialchars($order['shipping_pincode'] ?? '') ?>
            </div>
        </div>

        <!-- Items -->
        <div class="small fw-semibold mb-2" style="color:var(--color-text-muted)">
            ITEMS ORDERED
        </div>
        <?php foreach ($order['items'] as $item): ?>
        <div class="d-flex justify-content-between mb-2">
            <div>
                <span class="fw-semibold"><?= htmlspecialchars($item['product_name']) ?></span>
                <?php if (!empty($item['variant_info'])): ?>
                    <span class="small ms-1" style="color:var(--color-text-muted)">
                        (<?= htmlspecialchars($item['variant_info']) ?>)
                    </span>
                <?php endif; ?>
                <span class="small ms-1" style="color:var(--color-text-muted)">
                    × <?= $item['quantity'] ?>
                </span>
            </div>
            <div class="fw-semibold">
                <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                <?= number_format($item['total'], 2) ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="d-flex gap-3 justify-content-center">
        <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>"
           class="btn btn-brand-secondary">
            <i class="bi bi-house me-2"></i>Home
        </a>
        <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products"
           class="btn btn-brand-primary">
            <i class="bi bi-bag me-2"></i>Continue Shopping
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/brand.php';
?>
