<?php
/**
 * Budget Class
 * Handles budget management and comparison
 */
class Budget {
    private $db;
    private $conn;
    private $table = 'budgets';
    private $userId;

    public $id;
    public $monthly_limit;
    public $month_year;
    public $created_at;

    public function __construct($db, $userId = null) {
        $this->db = $db;
        $this->conn = $this->db->getConnection();
        $this->userId = $userId ?? ($_SESSION['user_id'] ?? null);
    }

    /**
     * Set or update budget for a month
     */
    public function setBudget($monthly_limit, $month_year) {
        $errors = [];

        // Validation
        if (empty($monthly_limit) || !is_numeric($monthly_limit) || $monthly_limit <= 0) {
            $errors[] = "Budget must be a positive number";
        }
        if (empty($month_year)) {
            $errors[] = "Month and year are required";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Check if budget exists for this month
        $checkQuery = "SELECT id FROM " . $this->table . " 
                       WHERE user_id = :user_id AND month_year = :month_year";
        $stmt = $this->conn->prepare($checkQuery);
        $stmt->bindParam(':user_id', $this->userId);
        $stmt->bindParam(':month_year', $month_year);
        $stmt->execute();

        try {
            if ($stmt->rowCount() > 0) {
                // Update existing budget
                $query = "UPDATE " . $this->table . " 
                          SET monthly_limit = :monthly_limit
                          WHERE user_id = :user_id AND month_year = :month_year";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':monthly_limit', $monthly_limit);
                $stmt->bindParam(':user_id', $this->userId);
                $stmt->bindParam(':month_year', $month_year);
                $stmt->execute();

                return ['success' => true, 'message' => 'Budget updated successfully'];
            } else {
                // Insert new budget
                $query = "INSERT INTO " . $this->table . " 
                          (user_id, monthly_limit, month_year, created_at)
                          VALUES (:user_id, :monthly_limit, :month_year, NOW())";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':user_id', $this->userId);
                $stmt->bindParam(':monthly_limit', $monthly_limit);
                $stmt->bindParam(':month_year', $month_year);
                $stmt->execute();

                return ['success' => true, 'message' => 'Budget set successfully'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }

    /**
     * Get budget for a specific month
     */
    public function getBudget($month_year) {
        $query = "SELECT monthly_limit FROM " . $this->table . " 
                  WHERE user_id = :user_id AND month_year = :month_year";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $this->userId);
            $stmt->bindParam(':month_year', $month_year);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['monthly_limit'] : null;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Compare expenses with budget
     */
    public function compareBudget($total_expenses, $month_year) {
        $budget = $this->getBudget($month_year);

        if ($budget === null) {
            return [
                'status' => 'no_budget',
                'message' => 'No budget set for this month',
                'budget' => null,
                'expenses' => $total_expenses,
                'remaining' => null,
                'percentage' => null
            ];
        }

        $remaining = $budget - $total_expenses;
        $percentage = ($total_expenses / $budget) * 100;

        $status = 'within';
        if ($percentage > 100) {
            $status = 'exceeded';
        } elseif ($percentage > 80) {
            $status = 'warning';
        }

        return [
            'status' => $status,
            'budget' => $budget,
            'expenses' => $total_expenses,
            'remaining' => $remaining,
            'percentage' => round($percentage, 2),
            'message' => $this->getStatusMessage($status, $percentage)
        ];
    }

    /**
     * Get status message based on budget comparison
     */
    private function getStatusMessage($status, $percentage) {
        $messages = [
            'within' => "You're on track! Used " . round($percentage, 1) . "% of your budget.",
            'warning' => "Warning! You've used " . round($percentage, 1) . "% of your budget.",
            'exceeded' => "Alert! You've exceeded your budget by " . round($percentage - 100, 1) . "%.",
            'no_budget' => 'No budget set for this month.'
        ];

        return $messages[$status] ?? $messages['no_budget'];
    }
}
?>
