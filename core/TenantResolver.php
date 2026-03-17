<?php
// core/TenantResolver.php
namespace Core;

class TenantResolver {
    private array  $config;
    private bool   $isMaster = false;
    private ?array $tenant   = null;

    public function __construct() {
        $this->config = require \BASE_PATH . '/config/app.php';
    }

    public function resolve(): ?array {
        $mode = $this->config['tenant_mode'] ?? 'path';
        if ($mode === 'path')   return $this->resolveByPath();
        if ($mode === 'domain') return $this->resolveByDomain();
        return null;
    }

    public function isMasterAdminDomain(): bool {
        return $this->isMaster;
    }

    private function resolveByPath(): ?array {
        $uri        = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $baseFolder = defined('BASE_FOLDER') ? \BASE_FOLDER : '';

        if ($baseFolder && str_starts_with($uri, $baseFolder)) {
            $uri = substr($uri, strlen($baseFolder));
        }

        $uri      = '/' . ltrim($uri, '/');
        $segments = array_values(array_filter(explode('/', $uri)));
        $first    = $segments[0] ?? '';

        if ($first === '' || $first === 'admin') {
            $this->isMaster = true;
            return null;
        }

        $this->tenant = $this->findBySlug($first);

        if (!$this->tenant) {
            $this->isMaster = true;
            return null;
        }

        return $this->tenant;
    }

    private function resolveByDomain(): ?array {
        $host = explode(':', $_SERVER['HTTP_HOST'] ?? '')[0];
        if ($host === ($this->config['master_domain'] ?? '')) {
            $this->isMaster = true;
            return null;
        }
        $this->tenant = $this->findByDomain($host);
        return $this->tenant;
    }

    private function findBySlug(string $slug): ?array {
        $db   = \Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM tenants WHERE slug = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    private function findByDomain(string $domain): ?array {
        $db   = \Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM tenants WHERE domain = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$domain]);
        return $stmt->fetch() ?: null;
    }
}