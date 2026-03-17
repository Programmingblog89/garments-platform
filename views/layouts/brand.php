<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? $tenant['brand_name'] ?? 'Store') ?></title>

    <!-- Dynamic theme CSS (CSS variables per tenant) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/theme-css">

    <!-- Bootstrap (structure only — colours from theme) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <?php
    $hf = urlencode(($theme['font_heading'] ?? 'Playfair Display') . ':wght@400;700');
    $bf = urlencode(($theme['font_body']    ?? 'Inter')            . ':wght@300;400;500;600');
    ?>
    <link href="https://fonts.googleapis.com/css2?family=<?= $hf ?>&family=<?= $bf ?>&display=swap" rel="stylesheet">

    <style>
        body {
            background-color : var(--color-bg, #fff);
            color            : var(--color-text, #212529);
            font-family      : var(--font-body, 'Inter', sans-serif);
            font-size        : var(--font-size-base, 16px);
        }
        h1,h2,h3,h4,h5,h6 { font-family: var(--font-heading,'Playfair Display',serif); }

        /* Navbar */
        .brand-navbar { background-color:var(--color-navbar-bg,#fff); border-bottom:1px solid var(--color-border,#dee2e6); }
        .brand-navbar .navbar-brand,
        .brand-navbar .nav-link { color:var(--color-navbar-text,#212529) !important; }
        .brand-navbar .nav-link:hover { color:var(--color-primary,#212529) !important; opacity:.75; }

        /* Buttons */
        .btn-brand-primary {
            background-color : var(--color-btn-primary,#212529);
            color            : var(--color-btn-primary-text,#fff) !important;
            border           : none;
            border-radius    : var(--border-radius,4px);
            font-weight      : 600;
            transition       : opacity .15s;
        }
        .btn-brand-primary:hover { opacity:.86; }

        .btn-brand-secondary {
            background-color : var(--color-btn-secondary,#6c757d);
            color            : var(--color-btn-secondary-text,#fff) !important;
            border           : none;
            border-radius    : var(--border-radius,4px);
            font-weight      : 600;
            transition       : opacity .15s;
        }
        .btn-brand-secondary:hover { opacity:.86; }

        /* Product cards */
        .product-card {
            border        : 1px solid var(--color-border,#dee2e6);
            border-radius : var(--border-radius,4px);
            background    : var(--color-surface,#f8f9fa);
            overflow      : hidden;
            transition    : box-shadow .2s, transform .2s;
            height        : 100%;
        }
        .product-card:hover { box-shadow:0 8px 24px rgba(0,0,0,.1); transform:translateY(-2px); }
        .product-card img { width:100%; aspect-ratio:3/4; object-fit:cover; }
        .product-card .card-body { padding:1rem; }
        .product-card .product-name  { font-weight:600; font-size:.92rem; color:var(--color-text); }
        .product-card .product-price { color:var(--color-primary); font-weight:700; }
        .product-card .product-price .original {
            text-decoration : line-through;
            color           : var(--color-text-muted);
            font-weight     : 400;
            font-size       : .85em;
            margin-left     : .3rem;
        }

        /* Footer */
        .brand-footer {
            background-color : var(--color-footer-bg,#212529);
            color            : var(--color-footer-text,#fff);
            padding          : 3rem 0 1.5rem;
            margin-top       : 4rem;
        }
        .brand-footer a { color:rgba(255,255,255,.7); text-decoration:none; }
        .brand-footer a:hover { color:#fff; }

        /* Cart badge */
        .cart-count-badge {
            background    : var(--color-accent,#dc3545);
            color         : #fff;
            border-radius : 50%;
            font-size     : .62rem;
            width:18px; height:18px;
            display       : flex; align-items:center; justify-content:center;
            position      : absolute; top:-4px; right:-6px;
        }

        /* Flash toasts */
        .flash-container { position:fixed; top:72px; right:1rem; z-index:9999; min-width:300px; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="brand-navbar navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>">
            <?php if (!empty($tenant['logo'])): ?>
                <img src="<?= BASE_URL ?>/public/images/logos/<?= htmlspecialchars($tenant['logo']) ?>"
                     alt="<?= htmlspecialchars($tenant['brand_name']) ?>" height="40">
            <?php else: ?>
                <?= htmlspecialchars($tenant['brand_name'] ?? 'Store') ?>
            <?php endif; ?>
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#brandNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="brandNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products">
                        All Products
                    </a>
                </li>
                <?php foreach ($categories as $cat): ?>
                <li class="nav-item">
                    <a class="nav-link"
                       href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products?category=<?= $cat['id'] ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <!-- Search -->
                <form action="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products" method="GET"
                      class="d-flex">
                    <input type="search" name="q" class="form-control form-control-sm"
                           placeholder="Search…" style="width:170px"
                           value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                </form>

                <!-- Cart -->
                <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/cart"
                   class="position-relative text-decoration-none" style="color:inherit">
                    <i class="bi bi-bag fs-5"></i>
                    <span class="cart-count-badge" id="cartCountBadge">0</span>
                </a>

                <!-- Account -->
                <?php if (!empty($customer)): ?>
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text fw-semibold">
                                <?= htmlspecialchars($customer['name']) ?>
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item"
                               href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/logout">
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
                <?php else: ?>
                <a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/login"
                   class="btn btn-brand-primary btn-sm">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- FLASH MESSAGES -->
<div class="flash-container">
    <?php if (!empty($flash['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow">
            <?= $flash['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (!empty($flash['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow">
            <?= $flash['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</div>

<!-- PAGE CONTENT -->
<main><?= $content ?? '' ?></main>

<!-- FOOTER -->
<footer class="brand-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <h5 class="text-white fw-bold"><?= htmlspecialchars($tenant['brand_name'] ?? '') ?></h5>
                <?php if (!empty($tenant['tagline'])): ?>
                    <p class="small opacity-75"><?= htmlspecialchars($tenant['tagline']) ?></p>
                <?php endif; ?>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-semibold mb-3">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>">Home</a></li>
                    <li><a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/products">Products</a></li>
                    <li><a href="<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/cart">Cart</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-semibold mb-3">Contact</h6>
                <ul class="list-unstyled small opacity-75">
                    <?php if (!empty($tenant['email'])): ?>
                        <li><i class="bi bi-envelope me-2"></i><?= htmlspecialchars($tenant['email']) ?></li>
                    <?php endif; ?>
                    <?php if (!empty($tenant['phone'])): ?>
                        <li><i class="bi bi-telephone me-2"></i><?= htmlspecialchars($tenant['phone']) ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center small opacity-50 mb-0">
            &copy; <?= date('Y') ?> <?= htmlspecialchars($tenant['brand_name'] ?? '') ?>. All rights reserved.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Update cart badge
fetch('<?= BASE_URL ?>/<?= htmlspecialchars($slug) ?>/cart/count')
    .then(r => r.json())
    .then(d => {
        const b = document.getElementById('cartCountBadge');
        if (b) b.textContent = d.count || 0;
    }).catch(() => {});
</script>
</body>
</html>
