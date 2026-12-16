<?php

class Database {
    private $connection;

    // Constructor runs automatically when you create a new Database object
    public function __construct() {
        try {
            // Create the PDO connection
            $this->connection = new PDO(DB_DSN, DB_USER, DB_PASSWORD);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Handle connection errors gracefully
            http_response_code(503);
            echo "Database unavailable.";
            exit;
        }
    }

    // Method to get the PDO connection
    public function getConnection() {
        return $this->connection;
    }
}

?>
