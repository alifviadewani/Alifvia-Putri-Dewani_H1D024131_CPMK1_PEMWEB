<?php
class Database {
    private static $instance = null;
    private $conn;
    private $host = 'localhost:3307';
    private $db_name = 'klinik-kita_db';
    private $username = 'root';
    private $password = '';

    private function __construct() {
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) { die("Koneksi Gagal: " . $e->getMessage()); }
    }

    public static function getInstance() {
        if (!self::$instance) { self::$instance = new Database(); }
        return self::$instance;
    }

    public function getConnection() { return $this->conn; }
}