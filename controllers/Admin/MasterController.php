<?php
// controllers/Admin/MasterController.php
namespace Controllers\Admin;

use Controllers\Controller;

abstract class MasterController extends Controller {

    protected function requireMasterAuth(): void {
        if (empty($_SESSION['master_admin_id'])) {
            $this->redirect('/admin/login');
        }
    }

    protected function currentAdmin(): array {
        return [
            'id'    => $_SESSION['master_admin_id']    ?? null,
            'name'  => $_SESSION['master_admin_name']  ?? 'Admin',
            'email' => $_SESSION['master_admin_email'] ?? '',
        ];
    }

    protected function masterView(string $view, array $data = []): void {
        $data['flash'] = $this->getFlash();
        $data['admin'] = $this->currentAdmin();
        $data['csrf']  = $this->generateCsrf();
        $this->view('master-admin.' . $view, $data);
    }
}