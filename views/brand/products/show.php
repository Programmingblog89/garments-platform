<?php ob_start(); ?>

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item">
                <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>"
                   style="color:var(--color-primary)">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products"
                   style="color:var(--color-primary)">Products</a>
            </li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Images -->
        <div class="col-md-6">
            <div class="rounded overflow-hidden mb-3"
                 style="background:var(--color-surface);border:1px solid var(--color-border)">
                <?php
                $primaryImg = null;
                foreach ($product['images'] as $img) {
                    if ($img['is_primary']) { $primaryImg = $img; break; }
                }
                if (!$primaryImg && !empty($product['images'])) $primaryImg = $product['images'][0];
                ?>
                <?php if ($primaryImg): ?>
                    <img id="mainImage"
                         src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($primaryImg['image_path']) ?>"
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         class="w-100" style="aspect-ratio:3/4;object-fit:cover">
                <?php else: ?>
                    <div style="aspect-ratio:3/4;display:flex;align-items:center;justify-content:center;color:var(--color-border)">
                        <i class="bi bi-image display-1"></i>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Thumbnails -->
            <?php if (count($product['images']) > 1): ?>
            <div class="d-flex gap-2 flex-wrap">
                <?php foreach ($product['images'] as $img): ?>
                <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($img['image_path']) ?>"
                     alt="" width="72" height="90"
                     class="rounded thumb-img"
                     style="object-fit:cover;cursor:pointer;border:2px solid var(--color-border)"
                     onclick="switchImage(this,'<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($img['image_path']) ?>')">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Details -->
        <div class="col-md-6">
            <?php if (!empty($product['category_name'])): ?>
                <span class="badge mb-2 small"
                      style="background:var(--color-surface);color:var(--color-text-muted);
                             border:1px solid var(--color-border)">
                    <?= htmlspecialchars($product['category_name']) ?>
                </span>
            <?php endif; ?>

            <h1 class="fw-bold mb-2" style="font-size:1.75rem">
                <?= htmlspecialchars($product['name']) ?>
            </h1>

            <!-- Price -->
            <div class="mb-3">
                <span class="fs-3 fw-bold" style="color:var(--color-primary)">
                    <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                    <?= number_format($product['sale_price'] ?? $product['price'], 2) ?>
                </span>
                <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                    <span class="ms-2 fs-5 text-decoration-line-through"
                          style="color:var(--color-text-muted)">
                        <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                        <?= number_format($product['price'], 2) ?>
                    </span>
                    <?php $disc = round((1 - $product['sale_price'] / $product['price']) * 100); ?>
                    <span class="badge ms-2"
                          style="background:var(--color-accent);color:#fff">
                        <?= $disc ?>% OFF
                    </span>
                <?php endif; ?>
            </div>

            <?php if (!empty($product['short_desc'])): ?>
                <p class="mb-4" style="color:var(--color-text-muted)">
                    <?= htmlspecialchars($product['short_desc']) ?>
                </p>
            <?php endif; ?>

            <!-- Add to cart form -->
            <form id="addToCartForm"
                  action="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/cart/add"
                  method="POST">
                <input type="hidden" name="csrf_token"  value="<?= htmlspecialchars($csrf) ?>">
                <input type="hidden" name="product_id"  value="<?= $product['id'] ?>">
                <input type="hidden" name="variant_id"  id="selectedVariantId" value="">

                <!-- Sizes -->
                <?php
                $sizes  = array_unique(array_filter(array_column($product['variants'], 'size')));
                $colors = [];
                foreach ($product['variants'] as $v) {
                    if (!empty($v['color'])) $colors[$v['color']] = $v['color_hex'] ?? '#ccc';
                }
                ?>
                <?php if (!empty($sizes)): ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Size</label>
                    <div class="d-flex flex-wrap gap-2" id="sizeOptions">
                        <?php foreach ($sizes as $sz): ?>
                        <button type="button" class="btn btn-sm size-btn"
                                data-size="<?= htmlspecialchars($sz) ?>"
                                style="min-width:44px;border:2px solid var(--color-border);
                                       background:var(--color-surface);color:var(--color-text);
                                       border-radius:var(--border-radius)">
                            <?= htmlspecialchars($sz) ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Colours -->
                <?php if (!empty($colors)): ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Color</label>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($colors as $colorName => $hex): ?>
                        <button type="button" class="color-btn"
                                data-color="<?= htmlspecialchars($colorName) ?>"
                                title="<?= htmlspecialchars($colorName) ?>"
                                style="width:32px;height:32px;border-radius:50%;cursor:pointer;
                                       border:3px solid transparent;background:<?= htmlspecialchars($hex) ?>">
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <small id="selectedColorLabel" class="mt-1 d-block"
                           style="color:var(--color-text-muted)"></small>
                </div>
                <?php endif; ?>

                <!-- Qty -->
                <div class="mb-4 d-flex gap-3 align-items-center">
                    <label class="form-label small fw-semibold mb-0">Qty</label>
                    <div class="input-group" style="width:120px">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                onclick="changeQty(-1)">−</button>
                        <input type="number" name="quantity" id="qtyInput"
                               value="1" min="1" max="99"
                               class="form-control text-center form-control-sm">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                onclick="changeQty(1)">+</button>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-brand-primary flex-grow-1 py-2">
                        <i class="bi bi-bag-plus me-2"></i>Add to Cart
                    </button>
                </div>
            </form>

            <!-- Meta -->
            <div class="mt-4 pt-4" style="border-top:1px solid var(--color-border)">
                <?php if (!empty($product['fabric'])): ?>
                    <div class="small mb-1">
                        <span class="fw-semibold">Fabric:</span>
                        <?= htmlspecialchars($product['fabric']) ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($product['sku'])): ?>
                    <div class="small mb-1">
                        <span class="fw-semibold">SKU:</span>
                        <?= htmlspecialchars($product['sku']) ?>
                    </div>
                <?php endif; ?>
                <div class="small">
                    <span class="fw-semibold">Availability:</span>
                    <?php if ($product['stock'] > 0): ?>
                        <span style="color:#48bb78">In Stock (<?= $product['stock'] ?> left)</span>
                    <?php else: ?>
                        <span class="text-danger">Out of Stock</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Description -->
    <?php if (!empty($product['description'])): ?>
    <div class="mt-5 pt-4" style="border-top:1px solid var(--color-border)">
        <h5 class="fw-bold mb-3">Product Description</h5>
        <div style="color:var(--color-text-muted);line-height:1.85">
            <?= nl2br(htmlspecialchars($product['description'])) ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Related products -->
    <?php if (!empty($related)): ?>
    <div class="mt-5">
        <h5 class="fw-bold mb-4">You Might Also Like</h5>
        <div class="row g-3">
            <?php foreach ($related as $rel): ?>
            <div class="col-6 col-md-3">
                <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products/<?= htmlspecialchars($rel['slug']) ?>"
                   class="text-decoration-none">
                    <div class="product-card">
                        <?php if (!empty($rel['primary_image'])): ?>
                            <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($rel['primary_image']) ?>"
                                 alt="<?= htmlspecialchars($rel['name']) ?>">
                        <?php else: ?>
                            <div style="aspect-ratio:3/4;background:var(--color-surface);
                                        display:flex;align-items:center;justify-content:center">
                                <i class="bi bi-image fs-1" style="color:var(--color-border)"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <div class="product-name"><?= htmlspecialchars($rel['name']) ?></div>
                            <div class="product-price mt-1">
                                <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                                <?= number_format($rel['sale_price'] ?? $rel['price'], 2) ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function changeQty(d) {
    const i = document.getElementById('qtyInput');
    if (i) i.value = Math.max(1, Math.min(99, parseInt(i.value) + d));
}

function switchImage(thumb, src) {
    const m = document.getElementById('mainImage');
    if (m) m.src = src;
    document.querySelectorAll('.thumb-img').forEach(t => t.style.borderColor = 'var(--color-border)');
    thumb.style.borderColor = 'var(--color-primary)';
}

// Variant selection
const variants    = <?= json_encode($product['variants'] ?? []) ?>;
let selectedSize  = null;
let selectedColor = null;

document.querySelectorAll('.size-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.size-btn').forEach(b => {
            b.style.borderColor = 'var(--color-border)';
            b.style.background  = 'var(--color-surface)';
            b.style.color       = 'var(--color-text)';
        });
        btn.style.borderColor = 'var(--color-primary)';
        btn.style.background  = 'var(--color-primary)';
        btn.style.color       = 'var(--color-btn-primary-text)';
        selectedSize = btn.dataset.size;
        resolveVariant();
    });
});

document.querySelectorAll('.color-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.color-btn').forEach(b => b.style.outline = 'none');
        btn.style.outline = '3px solid var(--color-primary)';
        selectedColor = btn.dataset.color;
        const lbl = document.getElementById('selectedColorLabel');
        if (lbl) lbl.textContent = selectedColor;
        resolveVariant();
    });
});

function resolveVariant() {
    const match = variants.find(v =>
        (!selectedSize  || v.size  === selectedSize) &&
        (!selectedColor || v.color === selectedColor)
    );
    const inp = document.getElementById('selectedVariantId');
    if (inp) inp.value = match ? match.id : '';
}

// AJAX add to cart
const form = document.getElementById('addToCartForm');
if (form) {
    form.addEventListener('submit', e => {
        e.preventDefault();
        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(res => {
            const badge = document.getElementById('cartCountBadge');
            if (badge && res.cart_count !== undefined) badge.textContent = res.cart_count;
            showToast(res.message, res.success ? 'success' : 'danger');
        });
    });
}

function showToast(msg, type) {
    const c = document.querySelector('.flash-container');
    if (!c) return;
    const el = document.createElement('div');
    el.className = `alert alert-${type} alert-dismissible fade show shadow`;
    el.innerHTML = msg + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
    c.appendChild(el);
    setTimeout(() => el.remove(), 3500);
}
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/brand.php';
?>
