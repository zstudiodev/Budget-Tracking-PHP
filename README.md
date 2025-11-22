# Personal Budget & Expense Tracker

## Project Overview

A comprehensive personal budget and expense tracking system built with **PHP (OOP)**, **MySQL**, and modern web technologies. This application allows users to record, categorize, and track expenses with real-time budget comparison and detailed analytics.

**Developer:** Abanto Project  
**Date Created:** November 2025  
**Version:** 1.0

---

## Core Features

### ✅ Implemented Features

#### 1. **User Authentication & Security**
- User registration with password validation (minimum 6 characters)
- Secure login with bcrypt password hashing
- Session-based authentication
- Logout functionality
- Input validation and error handling

#### 2. **Dashboard**
- Overview of total monthly expenses
- Budget comparison with visual progress bar
- Expense breakdown by category
- Recent expense list with date sorting
- Monthly/yearly filter navigation

#### 3. **Expense Management (CRUD)**
- **Create:** Add new expenses with item name, category, amount, and date
- **Read:** View all expenses with filtering by month/year
- **Update:** Edit existing expense details
- **Delete:** Remove expenses with confirmation
- Form validation on all inputs

#### 4. **Budget Management**
- Set monthly budget limits
- Real-time budget comparison with expenses
- Status indicators:
  - ✅ Green: Within budget (0-80%)
  - ⚠️ Yellow: Warning zone (80-100%)
  - ❌ Red: Budget exceeded (>100%)
- Budget utilization percentage display

#### 5. **Expense Categories**
- Predefined categories: Food, Transportation, Entertainment, Utilities, Health, Shopping, Education, Other
- Category-based expense filtering
- Breakdown of expenses by category with percentages

#### 6. **Data Visualization & Reports**
- Category-wise expense summary table
- Expense data export to CSV format
- Monthly expense reports
- Category spending percentages

#### 7. **User Interface**
- Responsive design (works on desktop, tablet, mobile)
- Dark mode theme toggle with localStorage persistence
- Clean and intuitive navigation
- Color-coded alerts and status indicators
- Modern gradient UI with consistent styling

---

## Technical Stack

### Backend
- **Language:** PHP 7.4+ (Object-Oriented Programming)
- **Database:** MySQL 5.7+
- **Database Access:** PDO (PHP Data Objects)

### Frontend
- **HTML5:** Semantic markup
- **CSS3:** Responsive design with custom properties (CSS variables)
- **JavaScript:** Vanilla JS for interactivity (no external dependencies)

### Architecture
- **Design Pattern:** MVC-like structure with separate classes and views
- **Database Classes:** 
  - `Database.php` - PDO connection management
  - `User.php` - User authentication and management
  - `Expense.php` - Expense CRUD operations
  - `Budget.php` - Budget management and comparison

---

## Project Structure

```
Abanto/
├── config/
│   └── Database.php           # Database connection class
├── classes/
│   ├── User.php               # User authentication class
│   ├── Expense.php            # Expense management class
│   └── Budget.php             # Budget management class
├── public/
│   └── js/
│       └── main.js            # JavaScript utilities and interactions
├── views/
│   ├── header.php             # HTML header with CSS styles
│   └── footer.php             # HTML footer and script includes
├── uploads/                   # Directory for receipt uploads (bonus feature)
├── index.php                  # Login/Registration page
├── dashboard.php              # Main dashboard
├── add-expense.php            # Add new expense page
├── edit-expense.php           # Edit expense page
├── delete-expense.php         # Delete expense endpoint
├── budget.php                 # Budget management page
├── export.php                 # CSV export endpoint
├── logout.php                 # Logout endpoint
├── budget_tracker.sql         # Database schema and sample data
└── README.md                  # This file
```

---

## Installation & Setup Instructions

### Prerequisites
- XAMPP, WAMP, or similar PHP development environment
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Safari, Edge)

### Step 1: Database Setup

1. **Open phpMyAdmin:**
   - Navigate to `http://localhost/phpmyadmin/`

2. **Create Database:**
   - Click "New" on the left panel
   - Enter database name: `budget_tracker`
   - Click "Create"

3. **Import SQL File:**
   - Select the `budget_tracker` database
   - Go to "Import" tab
   - Choose `budget_tracker.sql` file from the project directory
   - Click "Import"

**Alternative (Command Line):**
```bash
mysql -u root -p < budget_tracker.sql
```

### Step 2: Configure Database Connection

Edit `config/Database.php` to match your environment:

```php
private $host = 'localhost';      # Your MySQL host
private $db_name = 'budget_tracker'; # Database name
private $user = 'root';           # MySQL username
private $password = '';           # MySQL password (if any)
```

### Step 3: File Placement

1. Extract project files to `C:\xampp\htdocs\Abanto\`
2. Ensure all directories are created (public, uploads, views, classes, config)

### Step 4: Access the Application

1. **Start XAMPP:**
   - Start Apache and MySQL services

2. **Open in Browser:**
   - Navigate to `http://localhost/Abanto/`

3. **Login with Demo Account:**
   - Username: `demouser`
   - Password: `password123`

---

## Usage Guide

### User Registration
1. Navigate to the login page
2. Fill in username and password (min 6 characters)
3. Click "Register"
4. Login with your new credentials

### Adding an Expense
1. Click "+ Add Expense" in navigation
2. Fill in the expense details:
   - **Item Name:** What was purchased (e.g., "Grocery Shopping")
   - **Category:** Select from dropdown
   - **Amount:** Enter expense amount
   - **Date:** Pick the expense date
3. Click "Add Expense"

### Viewing Dashboard
1. The dashboard shows:
   - Total expenses for the month
   - Budget status and remaining amount
   - Category breakdown
   - List of all expenses
2. Use month/year filters to view different periods

### Setting a Budget
1. Click "Budget" in navigation
2. Select month and year
3. Enter monthly budget limit
4. Click "Set Budget"
5. Dashboard will show budget comparison

### Editing/Deleting Expenses
1. From dashboard, locate the expense in the table
2. Click "Edit" to modify details
3. Click "Delete" to remove (confirm deletion)

### Exporting to CSV
1. Click "📥 Export CSV" button
2. CSV file downloads with current month's expenses
3. Open in Excel or spreadsheet application

### Dark Mode
- Click "🌙" button in navigation
- Theme preference is saved in browser

---

## Database Schema

### Users Table
```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Expenses Table
```sql
CREATE TABLE expenses (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  item_name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  amount DECIMAL(10, 2) NOT NULL,
  expense_date DATE NOT NULL,
  receipt_path VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Budgets Table
```sql
CREATE TABLE budgets (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  monthly_limit DECIMAL(10, 2) NOT NULL,
  month_year VARCHAR(7) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY user_month (user_id, month_year),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

---

## OOP Implementation

### Class Structure

#### **Database Class**
- **Purpose:** Manage PDO connection to MySQL
- **Methods:**
  - `connect()` - Establish database connection
  - `getConnection()` - Retrieve active connection

#### **User Class**
- **Purpose:** Handle user authentication
- **Properties:** id, username, password, created_at
- **Methods:**
  - `register($username, $password)` - Register new user
  - `login($username, $password)` - Authenticate user
  - `isLoggedIn()` - Check session status
  - `logout()` - Destroy session

#### **Expense Class**
- **Purpose:** Manage expense CRUD operations
- **Properties:** id, item_name, category, amount, expense_date
- **Methods:**
  - `addExpense()` - Create new expense
  - `getExpenses()` - Retrieve monthly expenses
  - `getExpenseById()` - Get single expense
  - `updateExpense()` - Modify expense
  - `deleteExpense()` - Remove expense
  - `getTotalExpenses()` - Sum monthly expenses
  - `getExpensesByCategory()` - Group by category
  - `getCategories()` - Return category array

#### **Budget Class**
- **Purpose:** Manage budget limits
- **Properties:** id, monthly_limit, month_year
- **Methods:**
  - `setBudget()` - Create/update budget
  - `getBudget()` - Retrieve budget limit
  - `compareBudget()` - Compare expenses vs budget
  - `getStatusMessage()` - Generate status message

---

## Key Programming Concepts Used

### ✅ OOP Principles
- **Classes & Objects:** Separate classes for each entity
- **Encapsulation:** Private properties, public methods
- **Inheritance:** Could be extended with more classes
- **Polymorphism:** Different implementations per class

### ✅ Control Structures
- **Conditionals:** if/else for validation and budget comparison
- **Loops:** foreach for displaying data arrays
- **Switch statements:** Status message generation

### ✅ PHP Superglobals
- **`$_POST`** - Form submissions (login, add/edit expense)
- **`$_GET`** - URL parameters (month, year, ID filtering)
- **`$_SESSION`** - User authentication state
- **`$_SERVER`** - Request method detection (GET/POST)

### ✅ Arrays
- Category dropdown array
- Expense record arrays from database
- Error message arrays
- Validation results arrays

### ✅ Database Operations (CRUD)
- **Create:** INSERT statements for new records
- **Read:** SELECT with WHERE clauses and JOINs
- **Update:** UPDATE with specific IDs
- **Delete:** DELETE with user authorization

### ✅ Security Features
- **Password Hashing:** bcrypt with password_hash()
- **Prepared Statements:** PDO parameterized queries
- **Input Validation:** Server-side validation
- **Session Authorization:** User ID verification
- **HTML Escaping:** htmlspecialchars() for output

---

## Bonus Features Implemented

### ✅ Dark Mode
- Toggle theme button in navigation
- CSS variables for color switching
- LocalStorage for preference persistence

### ✅ CSV Export
- Export monthly expenses to CSV
- Includes summary totals
- Compatible with Excel/Google Sheets

### ✅ Responsive Design
- Mobile-first CSS approach
- Grid and flexbox layouts
- Breakpoints for different screen sizes

### ✅ Data Visualization
- Category spending breakdown table
- Budget progress bar
- Status indicators (color-coded)
- Percentage calculations

### ✅ Advanced Features
- Month/year filtering
- Expense sorting by date
- Budget status comparisons
- Empty state messaging

---

## Potential Enhancements

1. **Receipt Upload** - Store and view receipt images
2. **Income Tracking** - Track income and calculate net savings
3. **Charts Library** - Integrate Chart.js for visual graphs
4. **Recurring Expenses** - Set up monthly recurring bills
5. **Expense Tags** - Add custom tags for better filtering
6. **Export to PDF** - Generate PDF reports
7. **Notifications** - Alert when budget exceeded
8. **Email Reports** - Monthly expense summaries via email
9. **Multi-currency** - Support for different currencies
10. **Budget Templates** - Pre-set budget categories

---

## Testing

### Test Account
- **Username:** demouser
- **Password:** password123

### Sample Data
The database includes sample expenses and budget for November 2025.

### Test Cases
1. **Registration:** Create new account
2. **Login:** Test with wrong/correct credentials
3. **Add Expense:** Add expense with valid/invalid data
4. **Edit Expense:** Modify existing expense
5. **Delete Expense:** Remove and confirm deletion
6. **Budget:** Set budget and verify comparison
7. **Filter:** Change month/year and verify data update
8. **Export:** Download CSV and verify format
9. **Dark Mode:** Toggle and check persistence
10. **Responsive:** View on different screen sizes

---

## Troubleshooting

### Issue: Database Connection Error
**Solution:** 
- Verify MySQL is running
- Check database name, username, password in `config/Database.php`
- Ensure `budget_tracker` database exists

### Issue: Login Not Working
**Solution:**
- Clear browser cookies
- Check if PHP sessions are enabled
- Verify user exists in database

### Issue: Expenses Not Showing
**Solution:**
- Check if user_id matches in database
- Verify expense dates are in selected month/year
- Check browser console for JavaScript errors

### Issue: 404 Page Not Found
**Solution:**
- Ensure files are in correct directory
- Check URL path matches folder structure
- Verify Apache mod_rewrite is not required

### Issue: Styles Not Loading
**Solution:**
- Check file path in HTML (should be `/Abanto/views/header.php`)
- Clear browser cache (Ctrl+Shift+Delete)
- Check browser developer tools for CSS errors

---

## File Permissions

Ensure proper write permissions for:
- `/uploads/` - For future receipt uploads
- `/config/` - Database configuration

**On Linux/Mac:**
```bash
chmod 755 uploads/
chmod 644 config/Database.php
```

---

## Security Best Practices Implemented

1. ✅ Password hashing with bcrypt
2. ✅ Prepared statements to prevent SQL injection
3. ✅ Session-based authentication
4. ✅ Input validation on all forms
5. ✅ HTML escaping for output
6. ✅ User authorization checks
7. ✅ Secure logout handling
8. ✅ Error messages don't reveal system details

---

## Performance Considerations

1. **Database Indexes:** Added on user_id, expense_date, category
2. **Query Optimization:** Uses specific SELECT queries
3. **Asset Loading:** Minimal external dependencies
4. **Caching:** Browser caching for CSS/JS
5. **Responsive Images:** Mobile-optimized layout

---

## Browser Compatibility

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ✅ Mobile browsers (iOS Safari, Chrome Mobile)

---

## Support & Contact

For issues or questions:
1. Check the README thoroughly
2. Review database setup steps
3. Check browser console for errors
4. Verify all files are in correct directories

---

## License

This project is created for educational purposes as part of a course assignment.

---

## Changelog

**Version 1.0 (Initial Release)**
- User authentication system
- Expense CRUD operations
- Budget management
- Dashboard with analytics
- CSV export
- Dark mode theme
- Responsive design

---

**Happy Budgeting! 💰**
