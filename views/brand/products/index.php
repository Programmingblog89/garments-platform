<?php ob_start(); ?>

<div class="container py-5">
    <div class="row g-4">

        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="p-3 rounded" style="background:var(--color-surface);border:1px solid var(--color-border)">
                <h6 class="fw-bold mb-3">Categories</h6>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-1">
                        <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products"
                           class="text-decoration-none"
                           style="color:<?= empty($_GET['category']) ? 'var(--color-primary)' : 'var(--color-text)' ?>;
                                  font-weight:<?= empty($_GET['category']) ? '600' : '400' ?>">
                            All Products
                        </a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                    <li class="mb-1">
                        <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products?category=<?= $cat['id'] ?>"
                           class="text-decoration-none"
                           style="color:<?= (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'var(--color-primary)' : 'var(--color-text)' ?>;
                                  font-weight:<?= (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? '600' : '400' ?>">
                            <?= htmlspecialchars($cat['name']) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Product grid -->
        <div class="col-md-9">
            <!-- Toolbar -->
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-0"><?= htmlspecialchars($title) ?></h5>
                    <span class="text-muted small"><?= count($products) ?> products</span>
                </div>
                <form method="GET" class="d-flex gap-2 align-items-center">
                    <?php if (!empty($_GET['category'])): ?>
                        <input type="hidden" name="category" value="<?= (int)$_GET['category'] ?>">
                    <?php endif; ?>
                    <select name="sort" class="form-select form-select-sm"
                            style="width:auto" onchange="this.form.submit()">
                        <option value="newest"     <?= $sort === 'newest'     ? 'selected':'' ?>>Newest</option>
                        <option value="price_asc"  <?= $sort === 'price_asc'  ? 'selected':'' ?>>Price ↑</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected':'' ?>>Price ↓</option>
                        <option value="name"       <?= $sort === 'name'       ? 'selected':'' ?>>Name A–Z</option>
                    </select>
                </form>
            </div>

            <?php if (!empty($search)): ?>
                <div class="alert alert-light small mb-4">
                    Showing results for "<strong><?= htmlspecialchars($search) ?></strong>"
                    <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products"
                       class="ms-2">Clear</a>
                </div>
            <?php endif; ?>

            <?php if (empty($products)): ?>
                <div class="text-center py-5" style="color:var(--color-text-muted)">
                    <i class="bi bi-bag-x display-4 d-block mb-3"></i>
                    <h5>No products found</h5>
                    <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products"
                       class="btn btn-brand-secondary btn-sm mt-2">Browse All</a>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($products as $product): ?>
                    <div class="col-6 col-lg-4">
                        <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products/<?= htmlspecialchars($product['slug']) ?>"
                           class="text-decoration-none">
                            <div class="product-card h-100">
                                <?php if (!empty($product['primary_image'])): ?>
                                    <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>"
                                         alt="<?= htmlspecialchars($product['name']) ?>">
                                <?php else: ?>
                                    <div style="aspect-ratio:3/4;background:var(--color-surface);
                                                display:flex;align-items:center;justify-content:center">
                                        <i class="bi bi-image fs-1" style="color:var(--color-border)"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body">
                                    <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
                                    <?php if (!empty($product['category_name'])): ?>
                                        <div class="small mb-1" style="color:var(--color-text-muted)">
                                            <?= htmlspecialchars($product['category_name']) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="product-price mt-1">
                                        <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                                        <?= number_format($product['sale_price'] ?? $product['price'], 2) ?>
                                        <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                                            <span class="original">
                                                <?= htmlspecialchars($tenant['currency_symbol'] ?? '₹') ?>
                                                <?= number_format($product['price'], 2) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/brand.php';
?>
