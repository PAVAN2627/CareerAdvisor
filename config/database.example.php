<?php
/**
 * Database Configuration Template
 * Copy this file to database.php and update with your database credentials
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'career_advisor';
    private $username = 'your_username';
    private $password = 'your_password';
    private $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection error: " . $e->getMessage();
        }
        return $this->conn;
    }
}
?>