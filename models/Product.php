<?php
namespace Models;

class Product extends BrandModel {
    protected string $table = 'products';

    public function getAll(bool $activeOnly = true): array {
        $sql = "SELECT p.*, c.name AS category_name,
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS primary_image
                FROM {$this->table} p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE 1=1";
        if ($activeOnly) $sql .= " AND p.is_active = 1";
        $sql .= " ORDER BY p.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getFeatured(int $limit = 8): array {
        $stmt = $this->db->prepare(
            "SELECT p.*, (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS primary_image
             FROM {$this->table} p
             WHERE p.is_featured = 1 AND p.is_active = 1
             ORDER BY p.created_at DESC LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug): array|false {
        return $this->where('slug', $slug);
    }

    public function getWithImages(int $id): array|false {
        $product = $this->find($id);
        if (!$product) return false;

        $stmt = $this->db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC, is_primary DESC");
        $stmt->execute([$id]);
        $product['images'] = $stmt->fetchAll();

        $stmt = $this->db->prepare("SELECT * FROM product_variants WHERE product_id = ? AND is_active = 1");
        $stmt->execute([$id]);
        $product['variants'] = $stmt->fetchAll();

        return $product;
    }

    public function search(string $q, ?int $categoryId = null): array {
        $sql    = "SELECT p.*, (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS primary_image
                   FROM {$this->table} p
                   WHERE p.is_active = 1 AND (p.name LIKE ? OR p.description LIKE ? OR p.sku LIKE ?)";
        $params = ["%$q%", "%$q%", "%$q%"];
        if ($categoryId) { $sql .= " AND p.category_id = ?"; $params[] = $categoryId; }
        $sql .= " ORDER BY p.name ASC LIMIT 50";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}