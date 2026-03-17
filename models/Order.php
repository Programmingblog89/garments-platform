<?php
namespace Models;

class Order extends BrandModel {
    protected string $table = 'orders';

    public function getWithItems(int $orderId): array|false {
        $order = $this->find($orderId);
        if (!$order) return false;
        $stmt = $this->db->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        $order['items'] = $stmt->fetchAll();
        return $order;
    }

    public function generateOrderNumber(): string {
        do {
            $number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
            $stmt   = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE order_number = ?");
            $stmt->execute([$number]);
        } while ((int)$stmt->fetchColumn() > 0);
        return $number;
    }

    public function getByCustomer(int $customerId): array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE customer_id = ? ORDER BY created_at DESC");
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }
}