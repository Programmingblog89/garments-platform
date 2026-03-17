<?php ob_start(); ?>

<!-- Hero Banners -->
<?php if (!empty($banners)): ?>
<div id="heroBanners" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php foreach ($banners as $i => $banner): ?>
        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
            <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['image']) ?>"
                 class="d-block w-100" alt="<?= htmlspecialchars($banner['title'] ?? '') ?>"
                 style="height:480px;object-fit:cover">
            <?php if (!empty($banner['title'])): ?>
            <div class="carousel-caption" style="color:<?= htmlspecialchars($banner['text_color']) ?>">
                <h2 class="fw-bold display-6"><?= htmlspecialchars($banner['title']) ?></h2>
                <?php if (!empty($banner['subtitle'])): ?>
                    <p class="lead"><?= htmlspecialchars($banner['subtitle']) ?></p>
                <?php endif; ?>
                <?php if (!empty($banner['btn_text']) && !empty($banner['link_url'])): ?>
                    <a href="<?= htmlspecialchars($banner['link_url']) ?>"
                       class="btn btn-brand-primary btn-lg mt-2">
                        <?= htmlspecialchars($banner['btn_text']) ?>
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php if (count($banners) > 1): ?>
    <button class="carousel-control-prev" type="button"
            data-bs-target="#heroBanners" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button"
            data-bs-target="#heroBanners" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
    <?php endif; ?>
</div>
<?php else: ?>
<!-- Default hero -->
<div class="py-5 text-center" style="background:var(--color-surface)">
    <div class="container py-4">
        <h1 class="display-4 fw-bold mb-3"><?= htmlspecialchars($tenant['brand_name']) ?></h1>
        <?php if (!empty($tenant['tagline'])): ?>
            <p class="lead mb-4" style="color:var(--color-text-muted)">
                <?= htmlspecialchars($tenant['tagline']) ?>
            </p>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products"
           class="btn btn-brand-primary btn-lg px-5">Shop Now</a>
    </div>
</div>
<?php endif; ?>

<!-- Categories strip -->
<?php if (!empty($categories)): ?>
<div class="container my-5">
    <h4 class="fw-bold text-center mb-4">Shop by Category</h4>
    <div class="row g-3 justify-content-center">
        <?php foreach ($categories as $cat): ?>
        <div class="col-6 col-md-3 col-lg-2">
            <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products?category=<?= $cat['id'] ?>"
               class="text-decoration-none">
                <div class="text-center p-3 rounded"
                     style="background:var(--color-surface);border:1px solid var(--color-border);
                            transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)'"
                     onmouseout="this.style.transform=''">
                    <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                         style="width:56px;height:56px;background:var(--color-primary);
                                color:var(--color-btn-primary-text)">
                        <i class="bi bi-tag fs-5"></i>
                    </div>
                    <div class="small fw-semibold" style="color:var(--color-text)">
                        <?= htmlspecialchars($cat['name']) ?>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Featured Products -->
<?php if (!empty($featured)): ?>
<div class="container my-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="fw-bold mb-0">Featured Products</h4>
        <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products"
           class="btn btn-brand-secondary btn-sm">View All</a>
    </div>
    <div class="row g-3">
        <?php foreach ($featured as $product): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products/<?= htmlspecialchars($product['slug']) ?>"
               class="text-decoration-none">
                <div class="product-card">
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
                        <div class="product-name mb-1"><?= htmlspecialchars($product['name']) ?></div>
                        <div class="product-price">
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
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/brand.php';
?>
