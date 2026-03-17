<?php
// config/database.php
// Master database — stores only tenant registry and themes
// Each brand's data lives in its OWN database (see DatabaseManager)

class Database {
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct() {
        $host    = 'localhost';
        $dbname  = 'garments_master';
        $user    = 'root';
        $pass    = '';
        $charset = 'utf8mb4';

        try {
            $this->connection = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=$charset",
                $user, $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (\PDOException $e) {
            die('Master DB connection failed: ' . $e->getMessage());
        }
    }

    public static function getInstance(): self {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->connection;
    }

    private function __clone() {}
    public function __wakeup() {}
}