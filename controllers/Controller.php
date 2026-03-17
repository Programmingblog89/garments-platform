<?php
// controllers/Controller.php
namespace Controllers;

class Controller {

    protected function view(string $view, array $data = []): void {
        extract($data);
        $viewFile = BASE_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            die("View not found: $view<br>Expected: $viewFile");
        }
        require $viewFile;
    }

    protected function redirect(string $url): void {
        if (!str_starts_with($url, 'http')) {
            $url = BASE_URL . $url;
        }
        header("Location: $url");
        exit;
    }

    protected function json(mixed $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function isPost(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function input(string $key, mixed $default = null): mixed {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function generateCsrf(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function validateCsrf(): void {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($token) || empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)) {
            $this->setFlash('error', 'Invalid request. Please try again.');
            $this->redirect('/');
        }
    }

    protected function setFlash(string $type, string $message): void {
        $_SESSION['flash'][$type] = $message;
    }

    protected function getFlash(): array {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function uploadImage(string $inputName, string $destDir, string $prefix = 'img'): string|false {
        if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) return false;
        $file    = $_FILES[$inputName];
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $mime    = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $allowed)) return false;
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = $prefix . '_' . time() . '_' . uniqid() . '.' . $ext;
        if (!is_dir($destDir)) mkdir($destDir, 0755, true);
        if (move_uploaded_file($file['tmp_name'], $destDir . '/' . $filename)) return $filename;
        return false;
    }
}