<?php


class Database {
    private $host = "localhost";
    private $db_name = "dental_crm";
    private $username = "root";
    private $password = "";
    private $port = "3307";
    
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch(PDOException $exception) {
            error_log("Database connection error: " . $exception->getMessage());
            return null;
        }
        return $this->conn;
    }
}

function getConnection() {
    $database = new Database();
    return $database->getConnection();
}

function getDB() {
    return getConnection();
}

// Note: do not instantiate or emit output here. Callers should handle connection and errors.
