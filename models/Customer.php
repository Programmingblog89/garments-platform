<?php
namespace Models;

class Customer extends BrandModel {
    protected string $table = 'customers';

    public function findByEmail(string $email): array|false {
        return $this->where('email', $email);
    }

    public function register(array $data): int|false {
        $data['password']   = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->create($data);
    }

    public function updateLastLogin(int $id): void {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }
}