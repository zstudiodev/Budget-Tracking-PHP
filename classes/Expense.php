<?php
/**
 * Expense Class
 * Handles expense CRUD operations
 */
class Expense {
    private $db;
    private $conn;
    private $table = 'expenses';
    private $userId;

    public $id;
    public $item_name;
    public $category;
    public $amount;
    public $expense_date;
    public $receipt_path;
    public $created_at;

    private $categories = ['Food', 'Transportation', 'Entertainment', 'Utilities', 'Health', 'Shopping', 'Education', 'Other'];

    public function __construct($db, $userId = null) {
        $this->db = $db;
        $this->conn = $this->db->getConnection();
        $this->userId = $userId ?? ($_SESSION['user_id'] ?? null);
    }

    /**
     * Get all expense categories
     */
    public function getCategories() {
        return $this->categories;
    }

    /**
     * Add new expense
     */
    public function addExpense($item_name, $category, $amount, $expense_date) {
        $errors = [];

        // Validation
        if (empty($item_name)) {
            $errors[] = "Item name is required";
        }
        if (empty($category)) {
            $errors[] = "Category is required";
        }
        if (empty($amount) || !is_numeric($amount) || $amount <= 0) {
            $errors[] = "Amount must be a positive number";
        }
        if (empty($expense_date)) {
            $errors[] = "Date is required";
        }
        if (!in_array($category, $this->categories)) {
            $errors[] = "Invalid category selected";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $query = "INSERT INTO " . $this->table . " 
                  (user_id, item_name, category, amount, expense_date, created_at)
                  VALUES (:user_id, :item_name, :category, :amount, :expense_date, NOW())";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $this->userId);
            $stmt->bindParam(':item_name', $item_name);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':expense_date', $expense_date);
            $stmt->execute();

            return ['success' => true, 'message' => 'Expense added successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }

    /**
     * Get all expenses for user
     */
    public function getExpenses($month = null, $year = null) {
        if (!$month || !$year) {
            $month = date('m');
            $year = date('Y');
        }

        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  AND MONTH(expense_date) = :month 
                  AND YEAR(expense_date) = :year
                  ORDER BY expense_date DESC";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $this->userId);
            $stmt->bindParam(':month', $month);
            $stmt->bindParam(':year', $year);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get expense by ID
     */
    public function getExpenseById($id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE id = :id AND user_id = :user_id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':user_id', $this->userId);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Update expense
     */
    public function updateExpense($id, $item_name, $category, $amount, $expense_date) {
        $errors = [];

        // Validation
        if (empty($item_name)) {
            $errors[] = "Item name is required";
        }
        if (empty($category)) {
            $errors[] = "Category is required";
        }
        if (empty($amount) || !is_numeric($amount) || $amount <= 0) {
            $errors[] = "Amount must be a positive number";
        }
        if (empty($expense_date)) {
            $errors[] = "Date is required";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $query = "UPDATE " . $this->table . " 
                  SET item_name = :item_name, category = :category, amount = :amount, expense_date = :expense_date
                  WHERE id = :id AND user_id = :user_id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':user_id', $this->userId);
            $stmt->bindParam(':item_name', $item_name);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':expense_date', $expense_date);
            $stmt->execute();

            return ['success' => true, 'message' => 'Expense updated successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }

    /**
     * Delete expense
     */
    public function deleteExpense($id) {
        $query = "DELETE FROM " . $this->table . " 
                  WHERE id = :id AND user_id = :user_id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':user_id', $this->userId);
            $stmt->execute();

            if ($stmt->rowCount() == 0) {
                return ['success' => false, 'message' => 'Expense not found'];
            }

            return ['success' => true, 'message' => 'Expense deleted successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Get total expenses for a month
     */
    public function getTotalExpenses($month = null, $year = null) {
        if (!$month || !$year) {
            $month = date('m');
            $year = date('Y');
        }

        $query = "SELECT SUM(amount) as total FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  AND MONTH(expense_date) = :month 
                  AND YEAR(expense_date) = :year";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $this->userId);
            $stmt->bindParam(':month', $month);
            $stmt->bindParam(':year', $year);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }

    /**
     * Get expenses by category
     */
    public function getExpensesByCategory($month = null, $year = null) {
        if (!$month || !$year) {
            $month = date('m');
            $year = date('Y');
        }

        $query = "SELECT category, SUM(amount) as total, COUNT(*) as count 
                  FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  AND MONTH(expense_date) = :month 
                  AND YEAR(expense_date) = :year
                  GROUP BY category
                  ORDER BY total DESC";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $this->userId);
            $stmt->bindParam(':month', $month);
            $stmt->bindParam(':year', $year);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>
