# Budget Tracker - API & Class Documentation

## Table of Contents
1. [Database Class](#database-class)
2. [User Class](#user-class)
3. [Expense Class](#expense-class)
4. [Budget Class](#budget-class)
5. [File Operations](#file-operations)

---

## Database Class

**File:** `config/Database.php`

### Purpose
Manages MySQL database connection using PDO (PHP Data Objects) for secure database access.

### Properties

```php
private $host = 'localhost';        // Database host
private $db_name = 'budget_tracker'; // Database name
private $user = 'root';             // MySQL username
private $password = '';             // MySQL password
private $conn;                      // PDO connection object
```

### Methods

#### `connect()`
Establishes connection to MySQL database using PDO.

**Returns:** PDO object or null on failure

**Error Handling:** Catches PDOException and logs connection errors

**Example Usage:**
```php
$db = new Database();
$conn = $db->connect();
if ($conn) {
    echo "Connected successfully";
}
```

#### `getConnection()`
Retrieves the active database connection.

**Returns:** PDO object

**Example Usage:**
```php
$db = new Database();
$connection = $db->getConnection();
```

### PDO Configuration
- **Error Mode:** PDO::ERRMODE_EXCEPTION (throws exceptions on errors)
- **Charset:** UTF8
- **Connection Type:** MySQLi

---

## User Class

**File:** `classes/User.php`

### Purpose
Handles user authentication, registration, login, and session management.

### Properties

```php
private $db;           // Database instance
private $conn;         // PDO connection
private $table = 'users';

public $id;            // User ID
public $username;      // Username
public $password;      // Password (hashed)
public $created_at;    // Account creation timestamp
```

### Constructor

```php
public function __construct($db)
// Parameters:
//   $db (Database) - Database instance
```

**Example:**
```php
$db = new Database();
$user = new User($db);
```

### Methods

#### `register($username, $password)`
Registers a new user account with validation.

**Parameters:**
- `$username` (string) - New username
- `$password` (string) - New password

**Returns:** Array
```php
[
    'success' => bool,
    'errors' => array,  // If success = false
    'message' => string // If success = true
]
```

**Validation Rules:**
- Username required and not empty
- Password required and minimum 6 characters
- Username must be unique

**Security:**
- Passwords hashed with bcrypt (PASSWORD_BCRYPT)
- Prepared statements prevent SQL injection

**Example:**
```php
$result = $user->register('newuser', 'password123');
if ($result['success']) {
    echo "Registration successful!";
} else {
    foreach ($result['errors'] as $error) {
        echo $error . "<br>";
    }
}
```

#### `login($username, $password)`
Authenticates user and creates session.

**Parameters:**
- `$username` (string) - Username
- `$password` (string) - Password (plain text)

**Returns:** Array
```php
[
    'success' => bool,
    'message' => string
]
```

**Process:**
1. Queries database for username
2. Verifies password using password_verify()
3. Creates $_SESSION on successful authentication
4. Sets $_SESSION['user_id'] and $_SESSION['username']

**Example:**
```php
$result = $user->login('demouser', 'password123');
if ($result['success']) {
    header('Location: dashboard.php');
} else {
    echo $result['message'];
}
```

#### `isLoggedIn()` (Static)
Checks if user has active session.

**Returns:** bool

**Example:**
```php
if (User::isLoggedIn()) {
    // User is logged in
} else {
    header('Location: index.php');
}
```

#### `logout()` (Static)
Destroys user session.

**Returns:** bool

**Example:**
```php
User::logout();
header('Location: index.php');
```

---

## Expense Class

**File:** `classes/Expense.php`

### Purpose
Manages expense CRUD operations, categorization, and analytics.

### Properties

```php
private $db;           // Database instance
private $conn;         // PDO connection
private $table = 'expenses';
private $userId;       // Current user ID

public $id;            // Expense ID
public $item_name;     // Expense description
public $category;      // Expense category
public $amount;        // Expense amount (decimal)
public $expense_date;  // Date of expense
public $receipt_path;  // Path to receipt file (optional)
public $created_at;    // Record creation timestamp
```

### Constructor

```php
public function __construct($db, $userId = null)
// Parameters:
//   $db (Database) - Database instance
//   $userId (int, optional) - User ID (defaults to $_SESSION['user_id'])
```

### Methods

#### `getCategories()`
Returns available expense categories.

**Returns:** Array of category strings

**Categories:**
- Food
- Transportation
- Entertainment
- Utilities
- Health
- Shopping
- Education
- Other

**Example:**
```php
$categories = $expense->getCategories();
foreach ($categories as $cat) {
    echo "<option>$cat</option>";
}
```

#### `addExpense($item_name, $category, $amount, $expense_date)`
Creates new expense record.

**Parameters:**
- `$item_name` (string) - Name/description of expense
- `$category` (string) - Category (must be in getCategories())
- `$amount` (float) - Amount spent
- `$expense_date` (string) - Date (YYYY-MM-DD format)

**Returns:** Array
```php
[
    'success' => bool,
    'errors' => array,  // If success = false
    'message' => string // If success = true
]
```

**Validation:**
- Item name required
- Category required and valid
- Amount required, numeric, and positive
- Date required

**Example:**
```php
$result = $expense->addExpense(
    'Grocery Shopping',
    'Food',
    65.50,
    '2025-11-15'
);
if ($result['success']) {
    echo "Expense added!";
}
```

#### `getExpenses($month = null, $year = null)`
Retrieves all expenses for a specific month.

**Parameters:**
- `$month` (int, optional) - Month (1-12, defaults to current)
- `$year` (int, optional) - Year (defaults to current)

**Returns:** Array of expense records
```php
[
    [
        'id' => 1,
        'item_name' => 'Grocery',
        'category' => 'Food',
        'amount' => 65.50,
        'expense_date' => '2025-11-15',
        ...
    ],
    ...
]
```

**Example:**
```php
$expenses = $expense->getExpenses(11, 2025);
foreach ($expenses as $exp) {
    echo $exp['item_name'] . " - $" . $exp['amount'];
}
```

#### `getExpenseById($id)`
Retrieves single expense record.

**Parameters:**
- `$id` (int) - Expense ID

**Returns:** Array or null

**Security:** Verifies user ownership before returning

**Example:**
```php
$expense_data = $expense->getExpenseById(5);
if ($expense_data) {
    echo "Amount: " . $expense_data['amount'];
}
```

#### `updateExpense($id, $item_name, $category, $amount, $expense_date)`
Updates existing expense record.

**Parameters:**
- `$id` (int) - Expense ID
- `$item_name` (string) - Updated name
- `$category` (string) - Updated category
- `$amount` (float) - Updated amount
- `$expense_date` (string) - Updated date

**Returns:** Array
```php
[
    'success' => bool,
    'errors' => array,  // If success = false
    'message' => string // If success = true
]
```

**Security:** Only expense owner can update

**Example:**
```php
$result = $expense->updateExpense(5, 'New Item', 'Food', 75.00, '2025-11-20');
if ($result['success']) {
    header('Location: dashboard.php');
}
```

#### `deleteExpense($id)`
Deletes expense record.

**Parameters:**
- `$id` (int) - Expense ID

**Returns:** Array
```php
[
    'success' => bool,
    'message' => string
]
```

**Security:** Only expense owner can delete

**Example:**
```php
$result = $expense->deleteExpense(5);
if ($result['success']) {
    echo "Expense deleted!";
}
```

#### `getTotalExpenses($month = null, $year = null)`
Calculates total spending for month.

**Parameters:**
- `$month` (int, optional) - Month number
- `$year` (int, optional) - Year

**Returns:** float (sum of amounts)

**Database Operation:** Uses SQL SUM() aggregate function

**Example:**
```php
$total = $expense->getTotalExpenses(11, 2025);
echo "Total: $" . number_format($total, 2);
```

#### `getExpensesByCategory($month = null, $year = null)`
Groups expenses by category with totals.

**Parameters:**
- `$month` (int, optional) - Month number
- `$year` (int, optional) - Year

**Returns:** Array
```php
[
    [
        'category' => 'Food',
        'total' => 120.50,
        'count' => 3
    ],
    [
        'category' => 'Transportation',
        'total' => 45.00,
        'count' => 1
    ],
    ...
]
```

**Database Operation:** Uses SQL GROUP BY with SUM() and COUNT()

**Example:**
```php
$categories = $expense->getExpensesByCategory(11, 2025);
foreach ($categories as $cat) {
    $percent = ($cat['total'] / $total) * 100;
    echo $cat['category'] . ": " . round($percent, 1) . "%";
}
```

---

## Budget Class

**File:** `classes/Budget.php`

### Purpose
Manages monthly budget limits and comparison with actual expenses.

### Properties

```php
private $db;           // Database instance
private $conn;         // PDO connection
private $table = 'budgets';
private $userId;       // Current user ID

public $id;            // Budget ID
public $monthly_limit; // Budget limit amount
public $month_year;    // Month (YYYY-MM format)
public $created_at;    // Record creation timestamp
```

### Constructor

```php
public function __construct($db, $userId = null)
// Parameters:
//   $db (Database) - Database instance
//   $userId (int, optional) - User ID (defaults to $_SESSION['user_id'])
```

### Methods

#### `setBudget($monthly_limit, $month_year)`
Creates or updates budget for a month.

**Parameters:**
- `$monthly_limit` (float) - Budget amount
- `$month_year` (string) - Month (YYYY-MM format, e.g., "2025-11")

**Returns:** Array
```php
[
    'success' => bool,
    'errors' => array,  // If success = false
    'message' => string // If success = true
]
```

**Behavior:**
- If budget exists for month: Updates it
- If new: Creates new record
- Uses UNIQUE constraint (user_id, month_year)

**Validation:**
- Amount required and positive
- Month/year required

**Example:**
```php
$result = $budget->setBudget(500.00, '2025-11');
if ($result['success']) {
    echo "Budget set to $500";
}
```

#### `getBudget($month_year)`
Retrieves budget limit for specific month.

**Parameters:**
- `$month_year` (string) - Month (YYYY-MM format)

**Returns:** float or null

**Example:**
```php
$limit = $budget->getBudget('2025-11');
if ($limit) {
    echo "Budget Limit: $" . $limit;
} else {
    echo "No budget set for this month";
}
```

#### `compareBudget($total_expenses, $month_year)`
Compares expenses against budget and generates status.

**Parameters:**
- `$total_expenses` (float) - Sum of monthly expenses
- `$month_year` (string) - Month (YYYY-MM format)

**Returns:** Array
```php
[
    'status' => 'within'|'warning'|'exceeded'|'no_budget',
    'budget' => float,
    'expenses' => float,
    'remaining' => float,
    'percentage' => float, // 0-100+
    'message' => string    // Human-readable status
]
```

**Status Values:**
- **within:** Used 0-80% of budget ✅
- **warning:** Used 80-100% of budget ⚠️
- **exceeded:** Used over 100% of budget ❌
- **no_budget:** No budget set for month ❓

**Percentage Calculation:**
```
percentage = (expenses / budget) * 100
```

**Example:**
```php
$comparison = $budget->compareBudget($total_expenses, '2025-11');
echo "Status: " . $comparison['status'];
echo "Used: " . $comparison['percentage'] . "%";
echo $comparison['message'];

// Color-code based on status
if ($comparison['status'] == 'exceeded') {
    $color = 'red';
} elseif ($comparison['status'] == 'warning') {
    $color = 'orange';
} else {
    $color = 'green';
}
```

---

## File Operations

### Login/Registration Flow

**File:** `index.php`

```php
// Registration
$_POST['register'] = 'true'
└─> User->register()
    └─> Validate input
    └─> Check username exists
    └─> Hash password
    └─> Insert into database

// Login
$_POST['login'] = 'true'
└─> User->login()
    └─> Find user by username
    └─> Verify password
    └─> Create $_SESSION
    └─> Redirect to dashboard
```

### Dashboard Data Flow

**File:** `dashboard.php`

```php
// Load data
1. Check User::isLoggedIn()
2. Get expenses: Expense->getExpenses($month, $year)
3. Calculate total: Expense->getTotalExpenses()
4. Get categories: Expense->getExpensesByCategory()
5. Get budget: Budget->compareBudget()
6. Render dashboard with data
```

### Add Expense Flow

**File:** `add-expense.php`

```php
POST request
└─> Expense->addExpense()
    ├─> Validate form data
    ├─> Check category valid
    ├─> Insert into expenses table
    └─> Redirect to dashboard
```

### CSV Export Flow

**File:** `export.php`

```php
1. Get expenses: Expense->getExpenses($month, $year)
2. Format as CSV:
   - Headers: Date, Item Name, Category, Amount
   - Rows: expense data
   - Footer: Total
3. Set HTTP headers for file download
4. Output CSV content
```

---

## Database Queries Reference

### Users Table Queries

**Insert User:**
```sql
INSERT INTO users (username, password, created_at)
VALUES (:username, :password, NOW())
```

**Select User:**
```sql
SELECT id, username, password FROM users WHERE username = :username
```

### Expenses Table Queries

**Insert Expense:**
```sql
INSERT INTO expenses (user_id, item_name, category, amount, expense_date, created_at)
VALUES (:user_id, :item_name, :category, :amount, :expense_date, NOW())
```

**Select Monthly Expenses:**
```sql
SELECT * FROM expenses
WHERE user_id = :user_id
AND MONTH(expense_date) = :month
AND YEAR(expense_date) = :year
ORDER BY expense_date DESC
```

**Sum Monthly Expenses:**
```sql
SELECT SUM(amount) as total FROM expenses
WHERE user_id = :user_id
AND MONTH(expense_date) = :month
AND YEAR(expense_date) = :year
```

**Group by Category:**
```sql
SELECT category, SUM(amount) as total, COUNT(*) as count
FROM expenses
WHERE user_id = :user_id
AND MONTH(expense_date) = :month
AND YEAR(expense_date) = :year
GROUP BY category
ORDER BY total DESC
```

### Budgets Table Queries

**Insert/Update Budget:**
```sql
INSERT INTO budgets (user_id, monthly_limit, month_year, created_at)
VALUES (:user_id, :monthly_limit, :month_year, NOW())
ON DUPLICATE KEY UPDATE monthly_limit = :monthly_limit
```

**Select Budget:**
```sql
SELECT monthly_limit FROM budgets
WHERE user_id = :user_id AND month_year = :month_year
```

---

## Error Handling

### Try-Catch Pattern

All database operations use try-catch:

```php
try {
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':param', $value);
    $stmt->execute();
    return ['success' => true];
} catch (PDOException $e) {
    return [
        'success' => false,
        'errors' => ['Database error: ' . $e->getMessage()]
    ];
}
```

### Validation Error Array

Multiple validation errors returned as array:

```php
$errors = [];

if (empty($username)) {
    $errors[] = "Username is required";
}
if (strlen($password) < 6) {
    $errors[] = "Password too short";
}

if (!empty($errors)) {
    return ['success' => false, 'errors' => $errors];
}
```

---

## Security Practices

### Password Security
- Uses bcrypt hashing: `password_hash($password, PASSWORD_BCRYPT)`
- Verification: `password_verify($input, $hash)`

### SQL Injection Prevention
- All queries use prepared statements
- Parameters bound with `:placeholder` syntax
- User input never concatenated directly

### Session Management
- Session starts at page beginning
- User ID stored in $_SESSION['user_id']
- All operations verify user ownership

### Input Validation
- Server-side validation on all forms
- Empty checks, type checks, format checks
- HTML escaping on output: `htmlspecialchars()`

---

**Documentation Version:** 1.0  
**Last Updated:** November 2025  
**Compatibility:** PHP 7.4+, MySQL 5.7+
