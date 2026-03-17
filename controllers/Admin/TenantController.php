<?php
// controllers/Admin/TenantController.php
namespace Controllers\Admin;

use Models\Tenant;
use Models\TenantTheme;

class TenantController extends MasterController {

    private Tenant      $tenantModel;
    private TenantTheme $themeModel;

    public function __construct() {
        $this->tenantModel = new Tenant();
        $this->themeModel  = new TenantTheme();
    }

    public function index(): void {
        $this->requireMasterAuth();
        $this->masterView('tenants.index', [
            'title'   => 'All Brands',
            'tenants' => $this->tenantModel->allWithTheme(),
        ]);
    }

    public function create(): void {
        $this->requireMasterAuth();
        $this->masterView('tenants.create', [
            'title'    => 'Create New Brand',
            'defaults' => $this->themeModel->defaults(),
        ]);
    }

    public function store(): void {
        $this->requireMasterAuth();
        if (!$this->isPost()) $this->redirect('/admin/tenants/create');
        $this->validateCsrf();

        $errors = $this->validateInput($_POST);
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/admin/tenants/create');
        }

        $logo = null;
        if (!empty($_FILES['logo']['name'])) {
            $logo = $this->uploadImage('logo', BASE_PATH . '/public/images/logos', 'logo');
        }

        $tenantId = $this->tenantModel->create([
            'brand_name'  => trim($_POST['brand_name']),
            'slug'        => trim($_POST['slug']),
            'domain'      => trim($_POST['domain'])      ?: null,
            'db_host'     => trim($_POST['db_host'])     ?: 'localhost',
            'db_name'     => trim($_POST['db_name']),
            'db_user'     => trim($_POST['db_user'])     ?: 'root',
            'db_pass'     => trim($_POST['db_pass'])     ?: '',
            'tagline'     => trim($_POST['tagline'])     ?: null,
            'description' => trim($_POST['description']) ?: null,
            'email'       => trim($_POST['email'])       ?: null,
            'phone'       => trim($_POST['phone'])       ?: null,
            'logo'        => $logo,
            'plan'        => $_POST['plan'] ?? 'basic',
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        ]);

        if (!$tenantId) {
            $this->setFlash('error', 'Failed to create brand.');
            $this->redirect('/admin/tenants/create');
        }

        $this->themeModel->saveForTenant($tenantId, $this->themeModel->defaults());

        $this->setFlash('success', 'Brand created! Import database_brand.sql into database: <code>' . htmlspecialchars(trim($_POST['db_name'])) . '</code>');
        $this->redirect('/admin/tenants');
    }

    public function edit(string $id): void {
        $this->requireMasterAuth();
        $tenant = $this->tenantModel->find((int)$id);
        if (!$tenant) {
            $this->setFlash('error', 'Brand not found.');
            $this->redirect('/admin/tenants');
        }
        $this->masterView('tenants.edit', [
            'title'  => 'Edit: ' . $tenant['brand_name'],
            'tenant' => $tenant,
        ]);
    }

    public function update(string $id): void {
        $this->requireMasterAuth();
        if (!$this->isPost()) $this->redirect('/admin/tenants');
        $this->validateCsrf();

        $tenant = $this->tenantModel->find((int)$id);
        if (!$tenant) {
            $this->setFlash('error', 'Brand not found.');
            $this->redirect('/admin/tenants');
        }

        $errors = $this->validateInput($_POST, (int)$id);
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/admin/tenants/' . $id . '/edit');
        }

        $data = [
            'brand_name'  => trim($_POST['brand_name']),
            'slug'        => trim($_POST['slug']),
            'domain'      => trim($_POST['domain'])      ?: null,
            'db_host'     => trim($_POST['db_host'])     ?: 'localhost',
            'db_name'     => trim($_POST['db_name']),
            'db_user'     => trim($_POST['db_user'])     ?: 'root',
            'db_pass'     => trim($_POST['db_pass'])     ?: '',
            'tagline'     => trim($_POST['tagline'])     ?: null,
            'description' => trim($_POST['description']) ?: null,
            'email'       => trim($_POST['email'])       ?: null,
            'phone'       => trim($_POST['phone'])       ?: null,
            'plan'        => $_POST['plan'] ?? 'basic',
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (!empty($_FILES['logo']['name'])) {
            if ($tenant['logo']) {
                $old = BASE_PATH . '/public/images/logos/' . $tenant['logo'];
                if (file_exists($old)) @unlink($old);
            }
            $data['logo'] = $this->uploadImage('logo', BASE_PATH . '/public/images/logos', 'logo');
        }

        $this->tenantModel->update((int)$id, $data);
        $this->setFlash('success', 'Brand updated!');
        $this->redirect('/admin/tenants');
    }

    public function delete(string $id): void {
        $this->requireMasterAuth();
        $this->validateCsrf();
        $tenant = $this->tenantModel->find((int)$id);
        if ($tenant) {
            if ($tenant['logo']) {
                $p = BASE_PATH . '/public/images/logos/' . $tenant['logo'];
                if (file_exists($p)) @unlink($p);
            }
            $this->tenantModel->delete((int)$id);
            $this->setFlash('success', 'Brand deleted.');
        }
        $this->redirect('/admin/tenants');
    }

    public function toggleStatus(string $id): void {
        $this->requireMasterAuth();
        $this->validateCsrf();
        $tenant = $this->tenantModel->find((int)$id);
        if ($tenant) {
            $this->tenantModel->update((int)$id, [
                'is_active' => $tenant['is_active'] ? 0 : 1,
            ]);
            $this->setFlash('success', 'Status updated.');
        }
        $this->redirect('/admin/tenants');
    }

    private function validateInput(array $post, ?int $excludeId = null): array {
        $errors = [];
        if (empty(trim($post['brand_name'] ?? ''))) $errors[] = 'Brand name is required.';

        $slug = trim($post['slug'] ?? '');
        if (empty($slug))
            $errors[] = 'Slug is required.';
        elseif (!preg_match('/^[a-z0-9-]+$/', $slug))
            $errors[] = 'Slug: lowercase letters, numbers, hyphens only.';
        elseif (!$this->tenantModel->isSlugUnique($slug, $excludeId))
            $errors[] = 'Slug is already taken.';

        if (empty(trim($post['db_name'] ?? '')))
            $errors[] = 'Database name is required.';

        $domain = trim($post['domain'] ?? '');
        if ($domain && !$this->tenantModel->isDomainUnique($domain, $excludeId))
            $errors[] = 'Domain already assigned to another brand.';

        return $errors;
    }
}