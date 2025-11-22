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

$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

// Get all expenses for the month
$expenses = $expense->getExpenses($month, $year);

// Create CSV header
$csvData = "Date,Item Name,Category,Amount\n";

// Add data rows
foreach ($expenses as $exp) {
    $csvData .= sprintf(
        "\"%s\",\"%s\",\"%s\",\"%s\"\n",
        $exp['expense_date'],
        str_replace('"', '""', $exp['item_name']),
        $exp['category'],
        $exp['amount']
    );
}

// Add summary
$total = $expense->getTotalExpenses($month, $year);
$csvData .= "\n";
$csvData .= "Total Expenses,," . date('F Y', mktime(0, 0, 0, $month, 1)) . ",$" . $total;

// Set headers for file download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="expenses_' . $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.csv"');

// Output the CSV data
echo $csvData;
exit;
?>
