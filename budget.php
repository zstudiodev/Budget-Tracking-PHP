<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/User.php';
require_once 'classes/Budget.php';

if (!User::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$db = new Database();
$budget = new Budget($db);
$errors = [];
$success = '';

$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');
$month_year = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);

$currentBudget = $budget->getBudget($month_year);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = $budget->setBudget($_POST['monthly_limit'] ?? '', $month_year);

    if ($result['success']) {
        $success = $result['message'];
        $currentBudget = $_POST['monthly_limit'];
    } else {
        $errors = $result['errors'];
    }
}

include 'views/header.php';
?>

<header>
    <nav>
        <a href="dashboard.php" class="logo">💰 Budget Tracker</a>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="add-expense.php">+ Add Expense</a></li>
            <li><button class="theme-toggle" onclick="toggleTheme()">🌙</button></li>
            <li><form method="POST" action="logout.php" style="display: inline;"><button type="submit" class="logout-btn">Logout</button></form></li>
        </ul>
    </nav>
</header>

<div class="container">
    <div style="max-width: 600px; margin: 0 auto;">
        <div class="card">
            <h2>Set Monthly Budget</h2>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="month">Month</label>
                        <select id="month" name="month" onchange="location.href='budget.php?month='+this.value+'&year=<?php echo $year; ?>'">
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo $m; ?>" <?php echo ($m == $month) ? 'selected' : ''; ?>>
                                    <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="year">Year</label>
                        <select id="year" name="year" onchange="location.href='budget.php?month=<?php echo $month; ?>&year='+this.value">
                            <?php for ($y = 2020; $y <= date('Y') + 1; $y++): ?>
                                <option value="<?php echo $y; ?>" <?php echo ($y == $year) ? 'selected' : ''; ?>>
                                    <?php echo $y; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="monthly_limit">Monthly Budget Limit ($)</label>
                    <input type="number" id="monthly_limit" name="monthly_limit" step="0.01" min="0" required 
                           value="<?php echo htmlspecialchars($currentBudget ?? ''); ?>"
                           placeholder="Enter your budget limit">
                </div>

                <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 1rem;">
                    Set your spending limit for <strong><?php echo date('F Y', strtotime($month_year . '-01')); ?></strong>
                </p>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn-primary" style="flex: 1;">Set Budget</button>
                    <a href="dashboard.php" class="btn-secondary" style="flex: 1; text-align: center; text-decoration: none;">Back to Dashboard</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
