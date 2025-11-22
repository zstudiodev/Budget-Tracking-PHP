<?php
/**
 * Database Connection Class
 * Handles MySQL database connection using PDO
 */
class Database {
    private $host = 'localhost';
    private $db_name = 'budget_tracker';
    private $user = 'root';
    private $password = '';
    private $conn;

    /**
     * Connect to database
     */
    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db_name,
                $this->user,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch (PDOException $e) {
            echo 'Connection Error: ' . $e->getMessage();
            return null;
        }
    }

    /**
     * Get connection
     */
    public function getConnection() {
        return $this->connect();
    }
}
?>
