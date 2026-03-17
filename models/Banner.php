<?php
namespace Models;

class Banner extends BrandModel {
    protected string $table = 'banners';

    public function getActive(): array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY sort_order ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}