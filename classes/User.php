<?php
/**
 * User Class
 * Handles user authentication and management
 */
class User {
    private $db;
    private $conn;
    private $table = 'users';

    public $id;
    public $username;
    public $password;
    public $created_at;

    public function __construct($db) {
        $this->db = $db;
        $this->conn = $this->db->getConnection();
    }

    /**
     * Register a new user
     */
    public function register($username, $password) {
        // Validate input
        $errors = [];

        if (empty($username)) {
            $errors[] = "Username is required";
        }
        if (empty($password)) {
            $errors[] = "Password is required";
        }
        if (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters";
        }

        // Check if username already exists
        $checkQuery = "SELECT id FROM " . $this->table . " WHERE username = :username";
        $stmt = $this->conn->prepare($checkQuery);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $errors[] = "Username already exists";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Insert new user
        $query = "INSERT INTO " . $this->table . " (username, password, created_at)
                  VALUES (:username, :password, NOW())";

        try {
            $stmt = $this->conn->prepare($query);
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->execute();

            return ['success' => true, 'message' => 'Registration successful'];
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }

    /**
     * Login user
     */
    public function login($username, $password) {
        $query = "SELECT id, username, password FROM " . $this->table . " WHERE username = :username";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            if ($stmt->rowCount() == 0) {
                return ['success' => false, 'message' => 'Invalid username or password'];
            }

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!password_verify($password, $row['password'])) {
                return ['success' => false, 'message' => 'Invalid username or password'];
            }

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            return ['success' => true, 'message' => 'Login successful'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Logout user
     */
    public static function logout() {
        session_destroy();
        return true;
    }
}
?>
