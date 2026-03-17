<?php ob_start(); ?>

<div class="container py-5">
    <h3 class="fw-bold mb-4">Shopping Cart</h3>

    <?php if (empty($cart)): ?>
        <div class="text-center py-5">
            <i class="bi bi-bag display-3 d-block mb-3" style="color:var(--color-border)"></i>
            <h5 style="color:var(--color-text-muted)">Your cart is empty</h5>
            <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products"
               class="btn btn-brand-primary mt-3 px-5">Continue Shopping</a>
        </div>
    <?php else: ?>

    <div class="row g-4">
        <!-- Items -->
        <div class="col-lg-8">
            <div class="rounded overflow-hidden" style="border:1px solid var(--color-border)">
                <?php foreach ($cart as $key => $item): ?>
                <div class="p-3 d-flex gap-3 align-items-start cart-item-row"
                     data-key="<?= htmlspecialchars($key) ?>"
                     style="border-bottom:1px solid var(--color-border)">

                    <!-- Image -->
                    <div style="width:80px;flex-shrink:0">
                        <?php if (!empty($item['image'])): ?>
                            <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($item['image']) ?>"
                                 alt="" class="rounded"
                                 style="width:80px;height:100px;object-fit:cover">
                        <?php else: ?>
                            <div class="rounded d-flex align-items-center justify-content-center"
                                 style="width:80px;height:100px;background:var(--color-surface);color:var(--color-border)">
                                <i class="bi bi-image fs-3"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Details -->
                    <div class="flex-grow-1">
                        <div class="fw-semibold"><?= htmlspecialchars($item['name']) ?></div>
                        <?php if (!empty($item['variant_info'])): ?>
                            <small style="color:var(--color-text-muted)">
                                <?= htmlspecialchars($item['variant_info']) ?>
                            </small>
                        <?php endif; ?>
                        <div class="fw-bold mt-1" style="color:var(--color-primary)">
                            <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                            <?= number_format($item['price'], 2) ?>
                        </div>
                    </div>

                    <!-- Qty + Remove -->
                    <div class="d-flex flex-column align-items-end gap-2">
                        <div class="input-group input-group-sm" style="width:110px">
                            <button type="button" class="btn btn-outline-secondary"
                                    onclick="updateQty('<?= $key ?>',<?= $item['quantity'] - 1 ?>)">
                                −
                            </button>
                            <span class="input-group-text bg-transparent">
                                <?= $item['quantity'] ?>
                            </span>
                            <button type="button" class="btn btn-outline-secondary"
                                    onclick="updateQty('<?= $key ?>',<?= $item['quantity'] + 1 ?>)">
                                +
                            </button>
                        </div>
                        <button type="button" class="btn btn-sm p-0 text-danger"
                                onclick="removeItem('<?= $key ?>')">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                        <div class="small fw-semibold" style="color:var(--color-text-muted)">
                            <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                            <?= number_format($item['price'] * $item['quantity'], 2) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-3">
                <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products"
                   style="color:var(--color-primary);text-decoration:none;font-size:.9rem">
                    <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                </a>
            </div>
        </div>

        <!-- Summary -->
        <div class="col-lg-4">
            <div class="p-4 rounded" style="background:var(--color-surface);border:1px solid var(--color-border)">
                <h5 class="fw-bold mb-4">Order Summary</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span style="color:var(--color-text-muted)">Subtotal</span>
                    <span id="cartTotal">
                        <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                        <?= number_format($total, 2) ?>
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span style="color:var(--color-text-muted)">Shipping</span>
                    <span class="text-success">Free</span>
                </div>

                <hr style="border-color:var(--color-border)">

                <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                    <span>Total</span>
                    <span id="cartTotalFinal" style="color:var(--color-primary)">
                        <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                        <?= number_format($total, 2) ?>
                    </span>
                </div>

                <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/checkout"
                   class="btn btn-brand-primary w-100 py-2">
                    Proceed to Checkout <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <?php endif; ?>
</div>

<script>
const sym = '<?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>';
const cartUrl = '<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/cart';

function updateQty(key, qty) {
    const fd = new FormData();
    fd.append('key',      key);
    fd.append('quantity', qty);

    fetch(cartUrl + '/update', {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        if (!res.success) return;
        const badge = document.getElementById('cartCountBadge');
        if (badge) badge.textContent = res.cart_count;
        document.getElementById('cartTotal').textContent      = sym + res.total;
        document.getElementById('cartTotalFinal').textContent = sym + res.total;
        if (qty <= 0) {
            const row = document.querySelector(`.cart-item-row[data-key="${key}"]`);
            if (row) row.remove();
        }
        if (res.cart_count === 0) location.reload();
    });
}

function removeItem(key) { updateQty(key, 0); }
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/brand.php';
?>
