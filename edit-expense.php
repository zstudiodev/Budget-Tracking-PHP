<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/User.php';
require_once 'classes/Expense.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$db = new Database();
$expense = new Expense($db);
$errors = [];

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$expenseData = $expense->getExpenseById($id);
if (!$expenseData) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = $expense->updateExpense(
        $id,
        $_POST['item_name'] ?? '',
        $_POST['category'] ?? '',
        $_POST['amount'] ?? '',
        $_POST['expense_date'] ?? ''
    );

    if ($result['success']) {
        header('Location: dashboard.php?success=1');
        exit;
    } else {
        $errors = $result['errors'];
    }
}

$categories = $expense->getCategories();
include 'views/header.php';
?>

<header>
    <nav>
        <a href="dashboard.php" class="logo">💰 Budget Tracker</a>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="budget.php">Budget</a></li>
            <li><button class="theme-toggle" onclick="toggleTheme()">🌙</button></li>
            <li><form method="POST" action="logout.php" style="display: inline;"><button type="submit" class="logout-btn">Logout</button></form></li>
        </ul>
    </nav>
</header>

<div class="container">
    <div style="max-width: 600px; margin: 0 auto;">
        <div class="card">
            <h2>Edit Expense</h2>

            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="item_name">Item Name</label>
                    <input type="text" id="item_name" name="item_name" required value="<?php echo htmlspecialchars($expenseData['item_name']); ?>">
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                    <?php echo ($cat == $expenseData['category'] ? 'selected' : ''); ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="amount">Amount ($)</label>
                        <input type="number" id="amount" name="amount" step="0.01" min="0" required value="<?php echo htmlspecialchars($expenseData['amount']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="expense_date">Date</label>
                        <input type="date" id="expense_date" name="expense_date" required value="<?php echo htmlspecialchars($expenseData['expense_date']); ?>">
                    </div>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn-primary" style="flex: 1;">Update Expense</button>
                    <a href="dashboard.php" class="btn-secondary" style="flex: 1; text-align: center; text-decoration: none;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
