<?php ob_start(); ?>

<div class="container py-5" style="max-width:1000px">
    <h3 class="fw-bold mb-4">Checkout</h3>

    <form action="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/checkout/place-order" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <div class="row g-4">
            <!-- Left: Shipping + Payment -->
            <div class="col-lg-7">

                <!-- Saved addresses -->
                <?php if (!empty($addresses)): ?>
                <div class="p-4 rounded mb-4"
                     style="background:var(--color-surface);border:1px solid var(--color-border)">
                    <h5 class="fw-bold mb-3">Saved Addresses</h5>
                    <?php foreach ($addresses as $addr): ?>
                    <div class="form-check mb-2">
                        <input class="form-check-input saved-addr"
                               type="radio" name="_saved_address"
                               value="<?= $addr['id'] ?>"
                               id="addr<?= $addr['id'] ?>"
                               <?= $addr['is_default'] ? 'checked' : '' ?>
                               data-name="<?= htmlspecialchars($addr['full_name']) ?>"
                               data-phone="<?= htmlspecialchars($addr['phone']) ?>"
                               data-address="<?= htmlspecialchars($addr['address_line1'] . ($addr['address_line2'] ? ', ' . $addr['address_line2'] : '')) ?>"
                               data-city="<?= htmlspecialchars($addr['city']) ?>"
                               data-state="<?= htmlspecialchars($addr['state']) ?>"
                               data-pincode="<?= htmlspecialchars($addr['pincode']) ?>">
                        <label class="form-check-label small" for="addr<?= $addr['id'] ?>">
                            <strong><?= htmlspecialchars($addr['label'] ?? 'Address') ?>:</strong>
                            <?= htmlspecialchars($addr['address_line1']) ?>,
                            <?= htmlspecialchars($addr['city']) ?>,
                            <?= htmlspecialchars($addr['state']) ?> — <?= htmlspecialchars($addr['pincode']) ?>
                        </label>
                    </div>
                    <?php endforeach; ?>
                    <div class="form-check">
                        <input class="form-check-input saved-addr" type="radio"
                               name="_saved_address" value="new" id="addrNew">
                        <label class="form-check-label small" for="addrNew">
                            Use a new address
                        </label>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Shipping fields -->
                <div class="p-4 rounded mb-4"
                     style="background:var(--color-surface);border:1px solid var(--color-border)">
                    <h5 class="fw-bold mb-3">Shipping Address</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Full Name *</label>
                            <input type="text" name="shipping_name" class="form-control"
                                   value="<?= htmlspecialchars($customer['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Phone *</label>
                            <input type="text" name="shipping_phone" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-medium">Address *</label>
                            <input type="text" name="shipping_address" class="form-control"
                                   placeholder="House No., Street, Locality" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-medium">City *</label>
                            <input type="text" name="shipping_city" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-medium">State *</label>
                            <input type="text" name="shipping_state" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-medium">Pincode *</label>
                            <input type="text" name="shipping_pincode" class="form-control"
                                   maxlength="6" pattern="\d{6}" required>
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="p-4 rounded"
                     style="background:var(--color-surface);border:1px solid var(--color-border)">
                    <h5 class="fw-bold mb-3">Payment Method</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio"
                               name="payment_method" value="cod" id="pmCod" checked>
                        <label class="form-check-label" for="pmCod">
                            <i class="bi bi-cash me-2"></i>Cash on Delivery
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio"
                               name="payment_method" value="upi" id="pmUpi">
                        <label class="form-check-label" for="pmUpi">
                            <i class="bi bi-phone me-2"></i>UPI / QR Code
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                               name="payment_method" value="card" id="pmCard">
                        <label class="form-check-label" for="pmCard">
                            <i class="bi bi-credit-card me-2"></i>Debit / Credit Card
                        </label>
                    </div>
                    <div class="mt-3">
                        <label class="form-label small fw-medium">Order Note (optional)</label>
                        <textarea name="customer_note" class="form-control" rows="2"
                                  placeholder="Special instructions…"></textarea>
                    </div>
                </div>
            </div>

            <!-- Right: Summary -->
            <div class="col-lg-5">
                <div class="p-4 rounded" style="background:var(--color-surface);
                     border:1px solid var(--color-border);position:sticky;top:80px">
                    <h5 class="fw-bold mb-3">Order Summary</h5>

                    <?php foreach ($cart as $item): ?>
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="small flex-grow-1 me-2">
                            <span class="fw-semibold"><?= htmlspecialchars($item['name']) ?></span>
                            <?php if (!empty($item['variant_info'])): ?>
                                <br><span style="color:var(--color-text-muted)">
                                    <?= htmlspecialchars($item['variant_info']) ?>
                                </span>
                            <?php endif; ?>
                            <br><span style="color:var(--color-text-muted)">× <?= $item['quantity'] ?></span>
                        </div>
                        <div class="small fw-semibold">
                            <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                            <?= number_format($item['price'] * $item['quantity'], 2) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <hr style="border-color:var(--color-border)">

                    <div class="d-flex justify-content-between mb-1">
                        <span style="color:var(--color-text-muted)">Subtotal</span>
                        <span><?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?><?= number_format($total, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span style="color:var(--color-text-muted)">Shipping</span>
                        <span class="text-success">Free</span>
                    </div>

                    <hr style="border-color:var(--color-border)">

                    <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                        <span>Total</span>
                        <span style="color:var(--color-primary)">
                            <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                            <?= number_format($total, 2) ?>
                        </span>
                    </div>

                    <button type="submit" class="btn btn-brand-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-bag-check me-2"></i>Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Auto-fill shipping fields from saved address
document.querySelectorAll('.saved-addr').forEach(radio => {
    radio.addEventListener('change', function () {
        if (this.value === 'new') return;
        document.querySelector('[name="shipping_name"]').value    = this.dataset.name    || '';
        document.querySelector('[name="shipping_phone"]').value   = this.dataset.phone   || '';
        document.querySelector('[name="shipping_address"]').value = this.dataset.address || '';
        document.querySelector('[name="shipping_city"]').value    = this.dataset.city    || '';
        document.querySelector('[name="shipping_state"]').value   = this.dataset.state   || '';
        document.querySelector('[name="shipping_pincode"]').value = this.dataset.pincode || '';
    });
    if (radio.checked && radio.value !== 'new') {
        radio.dispatchEvent(new Event('change'));
    }
});
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/brand.php';
?>
