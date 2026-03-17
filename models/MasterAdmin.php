<?php
// models/MasterAdmin.php — MASTER DB
namespace Models;

class MasterAdmin extends Model {
    protected string $table = 'master_admins';

    public function findByEmail(string $email): array|false {
        return $this->where('email', $email);
    }

    public function updateLastLogin(int $id): void {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }
}