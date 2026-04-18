<?php
/**
 * Database Configuration
 * API Security Testing Lab
 */

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $conn;

    public function __construct() {
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->db_name = getenv('DB_NAME') ?: 'apilab';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') ?: '';
    }

    /**
     * Get database connection
     * Returns MySQLi connection for vulnerable mode (allows multi-query)
     * Returns PDO connection for secure mode (prepared statements)
     */
    public function getConnection() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);

        if ($this->conn->connect_error) {
            die(json_encode([
                'error' => 'Database connection failed',
                'details' => $this->conn->connect_error // VULNERABILITY: Verbose error
            ]));
        }

        $this->conn->set_charset('utf8mb4');
        return $this->conn;
    }

    /**
     * Secure PDO connection (used in secure mode)
     */
    public function getSecureConnection() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $pdo = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
            return $pdo;
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Database connection failed']));
        }
    }
}
