<?php
class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "user_management";
    public $conn;

    public function getConnection() {
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            // Set character set for security
            $this->conn->set_charset("utf8mb4");
            return $this->conn;
        } catch (Exception $e) {
            // Log error instead of displaying in production
            error_log($e->getMessage());
            die("Database connection error");
        }
    }
}
?>