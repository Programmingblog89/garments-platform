<?php
// controllers/Brand/BrandController.php
namespace Controllers\Brand;

use Controllers\Controller;
use Models\TenantTheme;
use Models\Tenant;
use Models\Category;

abstract class BrandController extends Controller {

    protected array  $tenant     = [];
    protected array  $theme      = [];
    protected array  $categories = [];
    protected string $slug       = '';

    public function __construct() {
        if (!defined('TENANT_ID')) { http_response_code(404); exit; }

        $this->tenant = (new Tenant())->find(TENANT_ID) ?: [];
        $this->slug   = TENANT_SLUG;

        $sessionKey = 'tenant_theme_' . TENANT_ID;
        if (!isset($_SESSION[$sessionKey])) {
            $tm = new TenantTheme();
            $_SESSION[$sessionKey] = $tm->getByTenant(TENANT_ID) ?: $tm->defaults();
        }
        $this->theme      = $_SESSION[$sessionKey];
        $this->categories = (new Category())->getTopLevel();
    }

    protected function requireLogin(): void {
        if (empty($_SESSION['customer_id_' . TENANT_ID])) {
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'] ?? '/';
            $this->setFlash('error', 'Please login to continue.');
            $this->redirect('/' . $this->slug . '/login');
        }
    }

    protected function isLoggedIn(): bool {
        return !empty($_SESSION['customer_id_' . TENANT_ID]);
    }

    protected function currentCustomer(): ?array {
        $tid = TENANT_ID;
        if (empty($_SESSION['customer_id_' . $tid])) return null;
        return [
            'id'    => $_SESSION['customer_id_'    . $tid],
            'name'  => $_SESSION['customer_name_'  . $tid] ?? '',
            'email' => $_SESSION['customer_email_' . $tid] ?? '',
        ];
    }

    protected function brandView(string $view, array $data = []): void {
        $data['tenant']     = $this->tenant;
        $data['theme']      = $this->theme;
        $data['categories'] = $this->categories;
        $data['flash']      = $this->getFlash();
        $data['csrf']       = $this->generateCsrf();
        $data['customer']   = $this->currentCustomer();
        $data['slug']       = $this->slug;
        $this->view('brand.' . $view, $data);
    }
}