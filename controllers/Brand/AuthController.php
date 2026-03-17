<?php
// controllers/Brand/AuthController.php
namespace Controllers\Brand;

use Models\Customer;

class AuthController extends BrandController {

    private Customer $customerModel;

    public function __construct() {
        parent::__construct();
        $this->customerModel = new Customer();
    }

    public function showRegister(string $slug): void {
        if ($this->isLoggedIn()) $this->redirect('/' . $slug);
        $this->brandView('auth.register', ['title' => 'Create Account']);
    }

    public function register(string $slug): void {
        if (!$this->isPost()) $this->redirect('/' . $slug . '/register');
        $this->validateCsrf();

        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $phone    = trim($_POST['phone']    ?? '');
        $password = $_POST['password']      ?? '';
        $confirm  = $_POST['password_confirmation'] ?? '';

        $errors = [];
        if (empty($name))                               $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
        if (strlen($password) < 6)                      $errors[] = 'Password must be at least 6 characters.';
        if ($password !== $confirm)                     $errors[] = 'Passwords do not match.';

        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/' . $slug . '/register');
        }

        if ($this->customerModel->findByEmail($email)) {
            $this->setFlash('error', 'An account with this email already exists.');
            $this->redirect('/' . $slug . '/register');
        }

        $customerId = $this->customerModel->register([
            'name'     => $name,
            'email'    => $email,
            'phone'    => $phone,
            'password' => $password,
        ]);

        if ($customerId) {
            $this->setSession($this->customerModel->find($customerId));
            $this->setFlash('success', 'Welcome! Account created.');
            $this->redirect('/' . $slug);
        } else {
            $this->setFlash('error', 'Registration failed. Please try again.');
            $this->redirect('/' . $slug . '/register');
        }
    }

    public function showLogin(string $slug): void {
        if ($this->isLoggedIn()) $this->redirect('/' . $slug);
        $this->brandView('auth.login', ['title' => 'Login']);
    }

    public function login(string $slug): void {
        if (!$this->isPost()) $this->redirect('/' . $slug . '/login');
        $this->validateCsrf();

        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';

        if (empty($email) || empty($password)) {
            $this->setFlash('error', 'Email and password are required.');
            $this->redirect('/' . $slug . '/login');
        }

        $customer = $this->customerModel->findByEmail($email);

        if (!$customer || !$this->customerModel->verifyPassword($password, $customer['password'])) {
            $this->setFlash('error', 'Invalid email or password.');
            $this->redirect('/' . $slug . '/login');
        }

        if (!$customer['is_active']) {
            $this->setFlash('error', 'Your account has been disabled.');
            $this->redirect('/' . $slug . '/login');
        }

        $this->setSession($customer);
        $this->customerModel->updateLastLogin($customer['id']);

        $redirect = $_SESSION['intended_url'] ?? '/' . $slug;
        unset($_SESSION['intended_url']);
        $this->redirect($redirect);
    }

    public function logout(string $slug): void {
        $tid = TENANT_ID;
        unset(
            $_SESSION['customer_id_'    . $tid],
            $_SESSION['customer_name_'  . $tid],
            $_SESSION['customer_email_' . $tid]
        );
        $this->redirect('/' . $slug);
    }

    private function setSession(array $customer): void {
        $tid = TENANT_ID;
        $_SESSION['customer_id_'    . $tid] = $customer['id'];
        $_SESSION['customer_name_'  . $tid] = $customer['name'];
        $_SESSION['customer_email_' . $tid] = $customer['email'];
    }
}