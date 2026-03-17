<?php
// core/DatabaseManager.php
namespace Core;

class DatabaseManager {

    private static array $connections = [];

    /**
     * Get brand DB connection using TENANT_DB_NAME constant.
     * Cached — master DB hit only once per request.
     */
    public static function getBrandConnection(): \PDO {
        if (!defined('TENANT_DB_NAME')) {
            throw new \RuntimeException('TENANT_DB_NAME not defined.');
        }

        $key = TENANT_DB_NAME;

        if (isset(self::$connections[$key])) {
            return self::$connections[$key];
        }

        $master = \Database::getInstance()->getConnection();
        $stmt   = $master->prepare("SELECT * FROM tenants WHERE id = ? LIMIT 1");
        $stmt->execute([TENANT_ID]);
        $tenant = $stmt->fetch();

        if (!$tenant) {
            die('Tenant not found in master DB.');
        }

        $host    = $tenant['db_host'] ?? 'localhost';
        $dbname  = $tenant['db_name'];
        $user    = $tenant['db_user'] ?? 'root';
        $pass    = $tenant['db_pass'] ?? '';

        try {
            $pdo = new \PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user, $pass,
                [
                    \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (\PDOException $e) {
            die("Brand DB connection failed for '{$dbname}': " . $e->getMessage());
        }

        self::$connections[$key] = $pdo;
        return $pdo;
    }
}