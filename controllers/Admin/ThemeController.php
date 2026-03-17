<?php
// controllers/Admin/ThemeController.php
namespace Controllers\Admin;

use Models\Tenant;
use Models\TenantTheme;

class ThemeController extends MasterController {

    private Tenant      $tenantModel;
    private TenantTheme $themeModel;

    public function __construct() {
        $this->tenantModel = new Tenant();
        $this->themeModel  = new TenantTheme();
    }

    public function edit(string $tenantId): void {
        $this->requireMasterAuth();
        $tenant = $this->tenantModel->find((int)$tenantId);
        if (!$tenant) {
            $this->setFlash('error', 'Brand not found.');
            $this->redirect('/admin/tenants');
        }
        $theme = $this->themeModel->getByTenant((int)$tenantId) ?: $this->themeModel->defaults();
        $this->masterView('themes.edit', [
            'title'    => 'Theme — ' . $tenant['brand_name'],
            'tenant'   => $tenant,
            'theme'    => $theme,
            'defaults' => $this->themeModel->defaults(),
        ]);
    }

    public function update(string $tenantId): void {
        $this->requireMasterAuth();
        if (!$this->isPost()) $this->redirect('/admin/tenants');
        $this->validateCsrf();

        $tenant = $this->tenantModel->find((int)$tenantId);
        if (!$tenant) {
            $this->setFlash('error', 'Brand not found.');
            $this->redirect('/admin/tenants');
        }

        $colorFields = [
            'primary_color', 'secondary_color', 'accent_color',
            'background_color', 'surface_color', 'text_color', 'text_muted_color',
            'border_color', 'navbar_bg', 'navbar_text',
            'footer_bg', 'footer_text',
            'btn_primary_bg', 'btn_primary_text',
            'btn_secondary_bg', 'btn_secondary_text',
        ];

        $data = [];
        foreach ($colorFields as $field) {
            $val          = trim($_POST[$field] ?? '#000000');
            $data[$field] = preg_match('/^#[0-9a-fA-F]{6}$/', $val) ? $val : '#000000';
        }

        $data['font_heading']   = trim($_POST['font_heading']   ?? 'Playfair Display');
        $data['font_body']      = trim($_POST['font_body']      ?? 'Inter');
        $data['font_size_base'] = trim($_POST['font_size_base'] ?? '16px');
        $data['border_radius']  = trim($_POST['border_radius']  ?? '4px');
        $data['navbar_style']   = in_array($_POST['navbar_style'] ?? '', ['light','dark','transparent'])
                                  ? $_POST['navbar_style'] : 'light';
        $data['layout_width']   = in_array($_POST['layout_width'] ?? '', ['boxed','fluid'])
                                  ? $_POST['layout_width'] : 'fluid';
        $data['custom_css']     = $_POST['custom_css'] ?? '';

        $this->themeModel->saveForTenant((int)$tenantId, $data);
        unset($_SESSION['tenant_theme_' . $tenantId]);
        $this->writeTenantCss((int)$tenantId);

        $this->setFlash('success', 'Theme saved!');
        $this->redirect('/admin/tenants/' . $tenantId . '/theme');
    }

    public function reset(string $tenantId): void {
        $this->requireMasterAuth();
        $this->validateCsrf();
        $tenant = $this->tenantModel->find((int)$tenantId);
        if ($tenant) {
            $this->themeModel->saveForTenant((int)$tenantId, $this->themeModel->defaults());
            unset($_SESSION['tenant_theme_' . $tenantId]);
            $this->writeTenantCss((int)$tenantId);
            $this->setFlash('success', 'Theme reset to defaults.');
        }
        $this->redirect('/admin/tenants/' . $tenantId . '/theme');
    }

    public function serveCss(): void {
        if (!defined('TENANT_ID')) { http_response_code(404); exit; }
        $static = BASE_PATH . '/public/css/tenants/tenant-' . TENANT_ID . '.css';
        header('Content-Type: text/css');
        header('Cache-Control: public, max-age=3600');
        if (file_exists($static)) {
            readfile($static);
        } else {
            echo $this->themeModel->generateCssVariables(TENANT_ID);
        }
        exit;
    }

    private function writeTenantCss(int $tenantId): void {
        $dir = BASE_PATH . '/public/css/tenants';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        file_put_contents("$dir/tenant-$tenantId.css",
            $this->themeModel->generateCssVariables($tenantId));
    }
}