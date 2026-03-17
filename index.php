<?php
// index.php
session_start();

define('BASE_PATH', __DIR__);

// ── Autoloader ───────────────────────────────────────────────
spl_autoload_register(function ($class) {
    $relative = str_replace('\\', '/', $class) . '.php';

    $file = BASE_PATH . '/' . $relative;
    if (file_exists($file)) { require_once $file; return; }

    $parts    = explode('/', $relative);
    $parts[0] = strtolower($parts[0]);
    $file2    = BASE_PATH . '/' . implode('/', $parts);
    if (file_exists($file2)) { require_once $file2; return; }
});

// ── Master DB config ─────────────────────────────────────────
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/functions.php';

// ── BASE_URL ─────────────────────────────────────────────────
$protocol   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host       = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseFolder = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
define('BASE_URL',    $protocol . '://' . $host . $baseFolder);
define('BASE_FOLDER', $baseFolder);

// ── Resolve tenant ───────────────────────────────────────────
require_once BASE_PATH . '/core/TenantResolver.php';
require_once BASE_PATH . '/core/DatabaseManager.php';

$tenantResolver = new Core\TenantResolver();
$tenant         = $tenantResolver->resolve();

define('IS_MASTER_ADMIN', $tenantResolver->isMasterAdminDomain());

if (!IS_MASTER_ADMIN && $tenant) {
    define('TENANT_ID',      (int)$tenant['id']);
    define('TENANT_SLUG',    $tenant['slug']);
    define('TENANT_NAME',    $tenant['brand_name']);
    define('TENANT_DB_NAME', $tenant['db_name']);
    define('TENANT_ACTIVE',  (bool)$tenant['is_active']);

    $sessionKey = 'tenant_theme_' . $tenant['id'];
    if (!isset($_SESSION[$sessionKey])) {
        $themeModel            = new Models\TenantTheme();
        $_SESSION[$sessionKey] = $themeModel->getByTenant($tenant['id'])
                                 ?: (new Models\TenantTheme())->defaults();
    }
} elseif (!IS_MASTER_ADMIN && !$tenant) {
    http_response_code(404);
    require BASE_PATH . '/views/errors/404.php';
    exit;
}

// ── Router ───────────────────────────────────────────────────
require_once BASE_PATH . '/core/Router.php';
$router = new Core\Router();

if (IS_MASTER_ADMIN) {
    require_once BASE_PATH . '/routes/master.php';
} else {
    require_once BASE_PATH . '/routes/brand.php';
}

$router->dispatch();