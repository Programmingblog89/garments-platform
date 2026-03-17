<?php ob_start(); ?>

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?= BASE_URL ?>/admin/tenants" class="btn btn-sm btn-light">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Theme Editor — <?= htmlspecialchars($tenant['brand_name']) ?></h4>
        <p class="text-muted small mb-0">Changes are reflected instantly on the brand storefront</p>
    </div>
    <a href="<?= BASE_URL ?>/<?= htmlspecialchars($tenant['slug']) ?>"
       target="_blank" class="ms-auto btn btn-sm btn-outline-secondary">
        <i class="bi bi-box-arrow-up-right me-1"></i>Preview Site
    </a>
</div>

<div class="row g-4">

    <!-- Controls -->
    <div class="col-lg-5 col-xl-4">
        <form action="<?= BASE_URL ?>/admin/tenants/<?= $tenant['id'] ?>/theme"
              method="POST" id="themeForm">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

            <?php
            $groups = [
                'Core Brand Colours' => [
                    ['primary_color',   'Primary'],
                    ['secondary_color', 'Secondary'],
                    ['accent_color',    'Accent / CTA'],
                ],
                'Background & Text' => [
                    ['background_color', 'Page Background'],
                    ['surface_color',    'Card / Surface'],
                    ['text_color',       'Body Text'],
                    ['text_muted_color', 'Muted Text'],
                    ['border_color',     'Borders'],
                ],
                'Navbar' => [
                    ['navbar_bg',   'Navbar Background'],
                    ['navbar_text', 'Navbar Text'],
                ],
                'Footer' => [
                    ['footer_bg',   'Footer Background'],
                    ['footer_text', 'Footer Text'],
                ],
                'Buttons' => [
                    ['btn_primary_bg',       'Primary Button BG'],
                    ['btn_primary_text',     'Primary Button Text'],
                    ['btn_secondary_bg',     'Secondary Button BG'],
                    ['btn_secondary_text',   'Secondary Button Text'],
                ],
            ];
            foreach ($groups as $groupName => $fields):
            ?>
            <div class="page-card mb-3">
                <div class="page-card-header">
                    <h6 class="fw-semibold mb-0 small"><?= $groupName ?></h6>
                </div>
                <div class="p-3">
                    <?php foreach ($fields as [$key, $label]): ?>
                    <div class="d-flex align-items-center mb-2">
                        <input type="color" name="<?= $key ?>" id="cp_<?= $key ?>"
                               value="<?= htmlspecialchars($theme[$key] ?? $defaults[$key]) ?>"
                               class="colour-picker flex-shrink-0"
                               data-target="<?= $key ?>"
                               style="width:36px;height:32px;padding:2px;border:1px solid #dee2e6;border-radius:4px;cursor:pointer">
                        <label for="cp_<?= $key ?>" class="small ms-2 me-auto mb-0">
                            <?= $label ?>
                        </label>
                        <input type="text" class="form-control form-control-sm colour-hex ms-2"
                               data-for="<?= $key ?>"
                               value="<?= htmlspecialchars($theme[$key] ?? $defaults[$key]) ?>"
                               style="width:88px;font-size:.75rem;font-family:monospace"
                               maxlength="7">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Typography -->
            <div class="page-card mb-3">
                <div class="page-card-header">
                    <h6 class="fw-semibold mb-0 small">Typography</h6>
                </div>
                <div class="p-3">
                    <div class="mb-2">
                        <label class="form-label small fw-medium mb-1">Heading Font</label>
                        <select name="font_heading" class="form-select form-select-sm">
                            <?php foreach (['Playfair Display','Merriweather','Lora',
                                            'Cormorant Garamond','Montserrat','Raleway','Oswald'] as $f): ?>
                            <option value="<?= $f ?>"
                                <?= ($theme['font_heading'] ?? 'Playfair Display') === $f ? 'selected' : '' ?>>
                                <?= $f ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-medium mb-1">Body Font</label>
                        <select name="font_body" class="form-select form-select-sm">
                            <?php foreach (['Inter','Poppins','Lato','Nunito',
                                            'Open Sans','Roboto','DM Sans'] as $f): ?>
                            <option value="<?= $f ?>"
                                <?= ($theme['font_body'] ?? 'Inter') === $f ? 'selected' : '' ?>>
                                <?= $f ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-medium mb-1">Font Size</label>
                        <select name="font_size_base" class="form-select form-select-sm">
                            <?php foreach (['14px','15px','16px','17px','18px'] as $s): ?>
                            <option value="<?= $s ?>"
                                <?= ($theme['font_size_base'] ?? '16px') === $s ? 'selected' : '' ?>>
                                <?= $s ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-medium mb-1">Border Radius</label>
                        <select name="border_radius" class="form-select form-select-sm">
                            <?php foreach (['0px','2px','4px','6px','8px','12px','20px'] as $r): ?>
                            <option value="<?= $r ?>"
                                <?= ($theme['border_radius'] ?? '4px') === $r ? 'selected' : '' ?>>
                                <?= $r ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Layout -->
            <div class="page-card mb-3">
                <div class="page-card-header">
                    <h6 class="fw-semibold mb-0 small">Layout</h6>
                </div>
                <div class="p-3">
                    <div class="mb-2">
                        <label class="form-label small fw-medium mb-1">Navbar Style</label>
                        <select name="navbar_style" class="form-select form-select-sm">
                            <option value="light" <?= ($theme['navbar_style'] ?? 'light') === 'light' ? 'selected' : '' ?>>Light</option>
                            <option value="dark"  <?= ($theme['navbar_style'] ?? '') === 'dark'  ? 'selected' : '' ?>>Dark</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-medium mb-1">Layout Width</label>
                        <select name="layout_width" class="form-select form-select-sm">
                            <option value="fluid" <?= ($theme['layout_width'] ?? 'fluid') === 'fluid' ? 'selected' : '' ?>>Fluid</option>
                            <option value="boxed" <?= ($theme['layout_width'] ?? '') === 'boxed' ? 'selected' : '' ?>>Boxed</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Custom CSS -->
            <div class="page-card mb-4">
                <div class="page-card-header">
                    <h6 class="fw-semibold mb-0 small">Custom CSS</h6>
                </div>
                <div class="p-3">
                    <textarea name="custom_css" class="form-control font-monospace"
                              rows="5" style="font-size:.78rem"
                              placeholder="/* extra overrides */"><?= htmlspecialchars($theme['custom_css'] ?? '') ?></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-check-lg me-2"></i>Save Theme
            </button>
        </form>

        <!-- Reset -->
        <form action="<?= BASE_URL ?>/admin/tenants/<?= $tenant['id'] ?>/theme/reset"
              method="POST" class="mt-2">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm w-100"
                    onclick="return confirm('Reset to default theme?')">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset to Defaults
            </button>
        </form>
    </div>

    <!-- Live Preview -->
    <div class="col-lg-7 col-xl-8">
        <div class="page-card" style="position:sticky;top:80px">
            <div class="page-card-header">
                <h6 class="fw-semibold mb-0">Live Preview</h6>
                <span class="text-muted small">Updates as you pick colours</span>
            </div>
            <div style="height:620px;overflow:hidden;border-radius:0 0 12px 12px">
                <div id="previewInner" style="height:100%;overflow-y:auto">

                    <!-- Navbar preview -->
                    <div id="prev-navbar"
                         style="padding:.75rem 1.25rem;display:flex;align-items:center;
                                justify-content:space-between;border-bottom:1px solid">
                        <strong id="prev-brand"><?= htmlspecialchars($tenant['brand_name']) ?></strong>
                        <div style="display:flex;gap:1rem;font-size:.85rem;align-items:center">
                            <span>Products</span>
                            <button id="prev-btn"
                                    style="padding:.3rem .9rem;border:none;border-radius:4px;
                                           font-size:.8rem;cursor:pointer">
                                Login
                            </button>
                        </div>
                    </div>

                    <!-- Hero preview -->
                    <div id="prev-hero" style="padding:2.5rem 1.5rem;text-align:center">
                        <h2 id="prev-heading" style="margin-bottom:.5rem">
                            <?= htmlspecialchars($tenant['brand_name']) ?>
                        </h2>
                        <p id="prev-sub" style="margin-bottom:1.25rem">
                            <?= htmlspecialchars($tenant['tagline'] ?? 'Premium Garments Collection') ?>
                        </p>
                        <button id="prev-cta"
                                style="padding:.65rem 2rem;border:none;border-radius:4px;
                                       font-size:.9rem;font-weight:600;cursor:pointer">
                            Shop Now
                        </button>
                    </div>

                    <!-- Product cards preview -->
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);
                                gap:1rem;padding:0 1.25rem 1.25rem">
                        <?php foreach (['Linen Kurta','Silk Saree','Cotton Shirt'] as $pname): ?>
                        <div class="prev-card" style="border-radius:6px;overflow:hidden;border:1px solid">
                            <div style="aspect-ratio:3/4;background:#e2e8f0;
                                        display:flex;align-items:center;justify-content:center;
                                        font-size:2.5rem">
                                👔
                            </div>
                            <div style="padding:.75rem">
                                <div class="prev-card-name"
                                     style="font-weight:600;font-size:.85rem;margin-bottom:.3rem">
                                    <?= $pname ?>
                                </div>
                                <div class="prev-card-price" style="font-weight:700">₹1,299</div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Footer preview -->
                    <div id="prev-footer"
                         style="padding:1.5rem;text-align:center;font-size:.8rem">
                        © <?= date('Y') ?> <?= htmlspecialchars($tenant['brand_name']) ?>. All rights reserved.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ── Colour picker ↔ hex input sync ───────────────────────────
document.querySelectorAll('.colour-picker').forEach(picker => {
    const hexInput = document.querySelector(`.colour-hex[data-for="${picker.dataset.target}"]`);
    if (!hexInput) return;
    picker.addEventListener('input', () => { hexInput.value = picker.value; updatePreview(); });
    hexInput.addEventListener('input', () => {
        if (/^#[0-9a-fA-F]{6}$/.test(hexInput.value)) {
            picker.value = hexInput.value;
            updatePreview();
        }
    });
});

// ── Live preview ─────────────────────────────────────────────
function g(name) {
    const el = document.querySelector(`input[name="${name}"]`);
    return el ? el.value : '#000';
}

function updatePreview() {
    const primary    = g('primary_color');
    const bg         = g('background_color');
    const surface    = g('surface_color');
    const text       = g('text_color');
    const textMuted  = g('text_muted_color');
    const border     = g('border_color');
    const navBg      = g('navbar_bg');
    const navText    = g('navbar_text');
    const footerBg   = g('footer_bg');
    const footerText = g('footer_text');
    const btnBg      = g('btn_primary_bg');
    const btnText    = g('btn_primary_text');
    const radius     = document.querySelector('select[name="border_radius"]')?.value || '4px';

    const inner = document.getElementById('previewInner');
    if (inner) { inner.style.background = bg; inner.style.color = text; }

    const nav = document.getElementById('prev-navbar');
    if (nav) {
        nav.style.background   = navBg;
        nav.style.color        = navText;
        nav.style.borderBottomColor = border;
    }

    const hero = document.getElementById('prev-hero');
    if (hero) hero.style.background = surface;

    const heading = document.getElementById('prev-heading');
    if (heading) heading.style.color = primary;

    const sub = document.getElementById('prev-sub');
    if (sub) sub.style.color = textMuted;

    [document.getElementById('prev-cta'), document.getElementById('prev-btn')].forEach(b => {
        if (!b) return;
        b.style.background   = btnBg;
        b.style.color        = btnText;
        b.style.borderRadius = radius;
    });

    document.querySelectorAll('.prev-card').forEach(c => {
        c.style.background   = surface;
        c.style.borderColor  = border;
        c.style.borderRadius = radius;
    });
    document.querySelectorAll('.prev-card-name').forEach(n => n.style.color = text);
    document.querySelectorAll('.prev-card-price').forEach(p => p.style.color = primary);

    const footer = document.getElementById('prev-footer');
    if (footer) { footer.style.background = footerBg; footer.style.color = footerText; }
}

// Run on load and on select change
updatePreview();
document.querySelectorAll('select').forEach(s => s.addEventListener('change', updatePreview));
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/master-admin.php';
?>
