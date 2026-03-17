<?php
// models/Tenant.php — MASTER DB
namespace Models;

class Tenant extends Model {
    protected string $table = 'tenants';

    public function allWithTheme(): array {
        $sql = "SELECT t.*, th.primary_color, th.accent_color, th.navbar_bg
                FROM {$this->table} t
                LEFT JOIN tenant_themes th ON th.tenant_id = t.id
                ORDER BY t.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function isSlugUnique(string $slug, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE slug = ?";
        $params = [$slug];
        if ($excludeId) { $sql .= ' AND id != ?'; $params[] = $excludeId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() === 0;
    }

    public function isDomainUnique(string $domain, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE domain = ?";
        $params = [$domain];
        if ($excludeId) { $sql .= ' AND id != ?'; $params[] = $excludeId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() === 0;
    }

    public function getMasterStats(): array {
        return [
            'total_tenants'  => (int)$this->db->query("SELECT COUNT(*) FROM tenants")->fetchColumn(),
            'active_tenants' => (int)$this->db->query("SELECT COUNT(*) FROM tenants WHERE is_active=1")->fetchColumn(),
        ];
    }
}