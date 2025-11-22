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

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$result = $expense->deleteExpense($id);

if ($result['success']) {
    header('Location: dashboard.php?deleted=1');
} else {
    header('Location: dashboard.php?error=1');
}
exit;
?>
