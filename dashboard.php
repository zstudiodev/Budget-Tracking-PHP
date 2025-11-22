<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/User.php';
require_once 'classes/Expense.php';
require_once 'classes/Budget.php';

// Check if user is logged in
if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$db = new Database();
$expense = new Expense($db);
$budget = new Budget($db);

$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');
$month_year = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);

// Get data
$expenses = $expense->getExpenses($month, $year);
$total_expenses = $expense->getTotalExpenses($month, $year);
$categoryExpenses = $expense->getExpensesByCategory($month, $year);
$budgetComparison = $budget->compareBudget($total_expenses, $month_year);

include 'views/header.php';
?>

<header>
    <nav>
        <a href="dashboard.php" class="logo">💰 Budget Tracker</a>
        <ul>
            <li><a href="add-expense.php">+ Add Expense</a></li>
            <li><a href="budget.php">Budget</a></li>
            <li><a href="export.php">📥 Export CSV</a></li>
            <li><button class="theme-toggle" onclick="toggleTheme()">🌙</button></li>
            <li><form method="POST" action="logout.php" style="display: inline;"><button type="submit" class="logout-btn">Logout</button></form></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h1>Dashboard</h1>
    
    <!-- Month Selector -->
    <div class="card">
        <form method="GET" class="form-row">
            <div class="form-group">
                <label for="month">Month</label>
                <select id="month" name="month">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?php echo $m; ?>" <?php echo ($m == $month) ? 'selected' : ''; ?>>
                            <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="year">Year</label>
                <select id="year" name="year">
                    <?php for ($y = 2020; $y <= date('Y') + 1; $y++): ?>
                        <option value="<?php echo $y; ?>" <?php echo ($y == $year) ? 'selected' : ''; ?>>
                            <?php echo $y; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group" style="padding-top: 1.75rem;">
                <button type="submit" class="btn-primary">Filter</button>
            </div>
        </form>
    </div>

    <!-- Stats Cards -->
    <div class="stats">
        <div class="stat-card" style="background: linear-gradient(135deg, #2563eb, #7c3aed);">
            <h3>Total Expenses</h3>
            <div class="amount">$<?php echo number_format($total_expenses, 2); ?></div>
        </div>
        
        <?php if ($budgetComparison['status'] != 'no_budget'): ?>
            <div class="stat-card" style="background: linear-gradient(135deg, #059669, #10b981);">
                <h3>Budget Limit</h3>
                <div class="amount">$<?php echo number_format($budgetComparison['budget'], 2); ?></div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, <?php echo ($budgetComparison['status'] == 'exceeded' ? '#dc2626' : '#d97706'); ?>, <?php echo ($budgetComparison['status'] == 'exceeded' ? '#b91c1c' : '#c97706'); ?>);">
                <h3>Remaining/Over</h3>
                <div class="amount">
                    <?php 
                    if ($budgetComparison['remaining'] >= 0) {
                        echo '$' . number_format($budgetComparison['remaining'], 2);
                    } else {
                        echo '-$' . number_format(abs($budgetComparison['remaining']), 2);
                    }
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Budget Alert -->
    <?php if ($budgetComparison['status'] != 'no_budget'): ?>
        <div class="card">
            <h3>Budget Status</h3>
            <?php 
            $alertClass = 'alert-success';
            if ($budgetComparison['status'] == 'warning') {
                $alertClass = 'alert-warning';
            } elseif ($budgetComparison['status'] == 'exceeded') {
                $alertClass = 'alert-danger';
            }
            ?>
            <div class="alert <?php echo $alertClass; ?>">
                <?php echo htmlspecialchars($budgetComparison['message']); ?>
            </div>
            <div class="progress-bar">
                <div class="progress-fill <?php echo ($budgetComparison['percentage'] > 80 ? 'warning' : '') . ($budgetComparison['percentage'] > 100 ? 'danger' : ''); ?>" 
                     style="width: <?php echo min($budgetComparison['percentage'], 100); ?>%;">
                </div>
            </div>
            <p style="margin-top: 0.5rem; text-align: right; color: var(--text-light);">
                <?php echo $budgetComparison['percentage']; ?>% used
            </p>
        </div>
    <?php endif; ?>

    <!-- Category Breakdown -->
    <?php if (!empty($categoryExpenses)): ?>
        <div class="card">
            <h3>Expenses by Category</h3>
            <table class="expense-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Count</th>
                        <th>Total Amount</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categoryExpenses as $cat): ?>
                        <?php 
                        $percentage = ($cat['total'] / $total_expenses) * 100;
                        ?>
                        <tr>
                            <td><span class="category-badge"><?php echo htmlspecialchars($cat['category']); ?></span></td>
                            <td><?php echo $cat['count']; ?></td>
                            <td>$<?php echo number_format($cat['total'], 2); ?></td>
                            <td><?php echo round($percentage, 1); ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Recent Expenses -->
    <div class="card">
        <h2>Recent Expenses</h2>
        
        <?php if (!empty($expenses)): ?>
            <table class="expense-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($expenses as $exp): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($exp['expense_date'])); ?></td>
                            <td><?php echo htmlspecialchars($exp['item_name']); ?></td>
                            <td><span class="category-badge"><?php echo htmlspecialchars($exp['category']); ?></span></td>
                            <td>$<?php echo number_format($exp['amount'], 2); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit-expense.php?id=<?php echo $exp['id']; ?>" class="btn-primary" style="text-decoration: none;">Edit</a>
                                    <a href="delete-expense.php?id=<?php echo $exp['id']; ?>" class="btn-danger" onclick="return confirm('Are you sure?');" style="text-decoration: none;">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-data">
                <p>No expenses recorded for this month.</p>
                <a href="add-expense.php" class="btn-primary" style="text-decoration: none; display: inline-block; margin-top: 1rem;">Add First Expense</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/footer.php'; ?>
