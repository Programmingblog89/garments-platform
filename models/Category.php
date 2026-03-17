<?php
namespace Models;

class Category extends BrandModel {
    protected string $table = 'categories';

    public function getTopLevel(): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE parent_id IS NULL AND is_active = 1 ORDER BY sort_order ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAll(): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY sort_order ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug): array|false {
        return $this->where('slug', $slug);
    }

    public function generateSlug(string $name, ?int $excludeId = null): string {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
        $base = $slug; $i = 1;
        while (!$this->isSlugUnique($slug, $excludeId)) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function isSlugUnique(string $slug, ?int $excludeId): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE slug = ?";
        $params = [$slug];
        if ($excludeId) { $sql .= ' AND id != ?'; $params[] = $excludeId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() === 0;
    }
}