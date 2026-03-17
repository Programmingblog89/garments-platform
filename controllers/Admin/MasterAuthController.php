<?php
// controllers/Admin/MasterAuthController.php
namespace Controllers\Admin;

use Models\MasterAdmin;

class MasterAuthController extends MasterController {

    private MasterAdmin $adminModel;

    public function __construct() {
        $this->adminModel = new MasterAdmin();
    }

    public function showLogin(): void {
        if (!empty($_SESSION['master_admin_id'])) {
            $this->redirect('/admin/dashboard');
        }
        $this->masterView('auth.login', ['title' => 'Master Admin Login']);
    }

    public function login(): void {
        if (!$this->isPost()) $this->redirect('/admin/login');
        $this->validateCsrf();

        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            $this->setFlash('error', 'Email and password are required.');
            $this->redirect('/admin/login');
        }

        $admin = $this->adminModel->findByEmail($email);

        if (!$admin || !$this->adminModel->verifyPassword($password, $admin['password'])) {
            $this->setFlash('error', 'Invalid email or password.');
            $this->redirect('/admin/login');
        }

        if (!$admin['is_active']) {
            $this->setFlash('error', 'Your account has been disabled.');
            $this->redirect('/admin/login');
        }

        $_SESSION['master_admin_id']    = $admin['id'];
        $_SESSION['master_admin_name']  = $admin['name'];
        $_SESSION['master_admin_email'] = $admin['email'];

        $this->adminModel->updateLastLogin($admin['id']);
        $this->redirect('/admin/dashboard');
    }

    public function logout(): void {
        unset(
            $_SESSION['master_admin_id'],
            $_SESSION['master_admin_name'],
            $_SESSION['master_admin_email']
        );
        $this->redirect('/admin/login');
    }
}