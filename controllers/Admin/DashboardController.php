<?php
// controllers/Admin/DashboardController.php
namespace Controllers\Admin;

use Models\Tenant;

class DashboardController extends MasterController {

    public function index(): void {
        $this->requireMasterAuth();
        $tenantModel = new Tenant();
        $this->masterView('dashboard', [
            'title'   => 'Master Dashboard',
            'stats'   => $tenantModel->getMasterStats(),
            'tenants' => $tenantModel->allWithTheme(),
        ]);
    }
}