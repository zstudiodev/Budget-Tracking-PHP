# Visual Reference Guide - Budget Tracker

## Application Flow Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                    BUDGET TRACKER APPLICATION                    │
└─────────────────────────────────────────────────────────────────┘

                         ┌──────────────┐
                         │  index.php   │
                         │ Login/Signup │
                         └──────┬───────┘
                                │
                    ┌───────────┴───────────┐
                    │                       │
              ┌─────▼─────┐          ┌─────▼─────┐
              │ User.php  │          │ User.php  │
              │ register  │          │  login    │
              └─────┬─────┘          └─────┬─────┘
                    │                      │
                    └──────────┬───────────┘
                               │
                        ┌──────▼──────┐
                        │ Session Set │
                        │ $_SESSION[] │
                        └──────┬──────┘
                               │
                        ┌──────▼───────────┐
                        │ dashboard.php    │
                        │ Main Dashboard   │
                        └──────┬───────────┘
                               │
              ┌────────────────┼────────────────┐
              │                │                │
         ┌────▼────┐    ┌─────▼─────┐   ┌─────▼─────┐
         │ Expense │    │  Budget   │   │  Export   │
         │  CRUD   │    │ Management│   │   CSV     │
         │ Pages   │    │ (budget)  │   │(export)   │
         └────┬────┘    └─────┬─────┘   └─────┬─────┘
              │               │               │
    ┌─────────┼─────────┐     │               │
    │         │         │     │               │
┌───▼──┐ ┌───▼───┐ ┌───▼──┐  │               │
│ Add  │ │ Edit  │ │Delete│  │               │
│ New  │ │       │ │      │  │               │
└──┬───┘ └───┬───┘ └──┬───┘  │               │
   │         │        │      │               │
   └─────┬───┴────┬───┘      │               │
         │        │          │               │
    ┌────▼────────▼──┐       │               │
    │ Expense.php    │       │               │
    │ CRUD Methods   │       │               │
    └────┬───────────┘       │               │
         │                   │               │
         └──────────┬────────┤               │
                    │        │               │
            ┌───────▼────┐   │               │
            │  Database  │   │               │
            │ (MySQL)    │   │               │
            └────────────┘   │               │
                             │               │
                        ┌────▼──────┐       │
                        │Budget.php │       │
                        │Methods    │       │
                        └────┬──────┘       │
                             │              │
                      ┌──────┴──────┐       │
                      │   Compare   │       │
                      │   Budget vs │       │
                      │  Expenses   │       │
                      └─────┬───────┘       │
                            │               │
              ┌─────────────┼───────────────┘
              │             │
         ┌────▼────┐    ┌───▼────┐
         │Dashboard│    │ CSV     │
         │ Display │    │ File    │
         └─────────┘    └────────┘
```

---

## Database Table Relationships

```
┌─────────────────────┐
│      users          │
├─────────────────────┤
│ id (PK)             │◄──────────┐
│ username (UNIQUE)   │           │
│ password            │           │
│ created_at          │           │ FK
└─────────────────────┘           │
                                  │
                         ┌────────┴──────────┐
                         │                   │
                   ┌─────▼────────────┐  ┌──▼──────────────┐
                   │   expenses       │  │    budgets      │
                   ├──────────────────┤  ├─────────────────┤
                   │ id (PK)          │  │ id (PK)         │
                   │ user_id (FK)     │  │ user_id (FK)    │
                   │ item_name        │  │ monthly_limit   │
                   │ category         │  │ month_year      │
                   │ amount           │  │ created_at      │
                   │ expense_date     │  └─────────────────┘
                   │ created_at       │
                   └──────────────────┘
                   
                   Indexes:
                   ├─ user_id, expense_date
                   └─ user_id, category, expense_date
```

---

## Class Hierarchy & Relationships

```
┌──────────────────────────────────────────────────┐
│                    Database                       │
│  • Manages PDO connection to MySQL               │
│  • Methods: connect(), getConnection()           │
├──────────────────────────────────────────────────┤
│                   (Uses)                          │
│              ↓         ↓         ↓                │
└──────────────┬─────────┬─────────┬────────────────┘
               │         │         │
        ┌──────▼──┐ ┌───▼──┐ ┌───▼──┐
        │   User  │ │Expense│ │Budget│
        ├────────┤ ├────────┤ ├──────┤
        │register│ │addExp  │ │setBud│
        │login   │ │getExp  │ │getBud│
        │isLoggin│ │updateEx│ │compar│
        │logout  │ │deleteEx│ │      │
        │        │ │getTotal│ │      │
        │        │ │getByCat│ │      │
        └────────┘ └────────┘ └──────┘
```

---

## User Journey & Page Flow

```
START
  │
  ▼
┌─────────────────────┐
│   index.php         │
│ Login/Registration  │
└────────┬────────────┘
         │
    ┌────┴────┐
    │          │
 New?     Have Account?
    │          │
    │     ┌────▼─────────┐
    │     │ Login Page   │
    │     │ (form)       │
    │     └────┬─────────┘
    │          │ Submit
    │     ┌────▼────────────┐
    │     │User::login()    │
    │     └────┬────────────┘
    │          │
    │     ┌────▼──────────────┐
    │     │Password correct?  │
    │     └──┬──────────┬─────┘
    │        │          │
    │       YES        NO
    │        │          │
    │        │     ┌────▼──────┐
    │        │     │Error Msg  │
    │        │     └────┬──────┘
    │        │          │
    │        │     Re-try login
    │        │
    │   ┌────▼────────────────┐
    │   │$_SESSION['user_id'] │
    │   │redirect to          │
    │   │dashboard.php        │
    │   └────┬────────────────┘
    │        │
    └────┬───┘
    ┌────▼──────────────┐
    │ dashboard.php     │
    │ Show:             │
    │ • Total expenses  │
    │ • Budget status   │
    │ • Category breakdown
    │ • Expense list    │
    └────┬──────────────┘
         │
    ┌────┴──────────────────────────┐
    │                               │
    │   Main Features Available     │
    │                               │
┌───▼──┬──────┬─────┬──────┬────────┴───┬───────┐
│      │      │     │      │            │       │
Add   Edit  Delete Budget Export  Dark  Logout
Exp   Exp   Exp    Mgmt   CSV    Mode
 │     │      │     │      │      │     │
 ▼     ▼      ▼     ▼      ▼      ▼     ▼
┌──────────────────────────────────────┐
│    Process & Return to Dashboard    │
└──────────────────────────────────────┘
         │
         ▼
     [REPEAT]
```

---

## Data Flow for Adding an Expense

```
User Interface
     │
     │ Form Submit
     ▼
add-expense.php
     │
     ├─ $_POST validation
     │  ├─ Check item_name not empty
     │  ├─ Check category selected
     │  ├─ Check amount > 0
     │  └─ Check date provided
     │
     ▼
Expense->addExpense()
     │
     ├─ Server-side validation
     │  ├─ Validate all fields
     │  ├─ Check category valid
     │  └─ Check amount numeric
     │
     ▼
PDO Prepared Statement
     │
     ├─ INSERT INTO expenses (...)
     ├─ Bind parameters
     └─ Execute query
     │
     ▼
MySQL Database
     │
     ├─ Validate constraints
     ├─ Check foreign key
     └─ Insert record
     │
     ▼
Success
     │
     ├─ Return ['success' => true]
     └─ Redirect to dashboard.php
         │
         ▼
    Dashboard reloads
         │
         ├─ Fetch updated expenses
         ├─ Recalculate totals
         └─ Redisplay with new data
```

---

## Budget Comparison Logic

```
Dashboard Loads
     │
     ├─ Get total_expenses for month
     ├─ Get budget_limit for month
     │
     ▼
Budget->compareBudget(total_expenses, month_year)
     │
     ├─ Calculate percentage
     │  └─ (expenses / budget) * 100
     │
     ├─ Determine status
     │  │
     │  ├─ IF percentage <= 80
     │  │  └─ status = 'within' (✅ Green)
     │  │
     │  ├─ ELSE IF percentage <= 100
     │  │  └─ status = 'warning' (⚠️ Yellow)
     │  │
     │  └─ ELSE
     │     └─ status = 'exceeded' (❌ Red)
     │
     ├─ Calculate remaining
     │  └─ remaining = budget - expenses
     │
     ├─ Generate message
     │  └─ Return human-readable status
     │
     ▼
Return Array
     │
     ├─ status: 'within'|'warning'|'exceeded'
     ├─ budget: amount
     ├─ expenses: amount
     ├─ remaining: amount
     ├─ percentage: decimal
     └─ message: string
     │
     ▼
Display on Dashboard
     │
     ├─ Show status card
     ├─ Animate progress bar
     ├─ Display color-coded alert
     └─ Show percentage text
```

---

## Authentication Sequence

```
User Login
     │
     ├─ Enter username & password
     │
     ▼
POST index.php
     │
     ├─ Receive $_POST data
     │
     ▼
User->login($username, $password)
     │
     ├─ Query database
     │  └─ SELECT * FROM users WHERE username = :username
     │
     ▼
User Found?
     │
     ├─ YES: Get user record
     │  │
     │  ▼
     │  password_verify($input, $hash)
     │  │
     │  ├─ Match?
     │  │  │
     │  │  ├─ YES:
     │  │  │  │
     │  │  │  ├─ $_SESSION['user_id'] = user_id
     │  │  │  ├─ $_SESSION['username'] = username
     │  │  │  │
     │  │  │  └─ Return ['success' => true]
     │  │  │
     │  │  └─ NO:
     │  │     └─ Return ['success' => false, 'Invalid password']
     │  │
     │  ▼
     │
     └─ NO: Return ['success' => false, 'User not found']
     │
     ▼
Redirect/Display Message
```

---

## Form Validation Flow

```
User Submits Form
     │
     ▼
PHP Script Receives $_POST
     │
     ▼
Create Errors Array
     │ errors = []
     │
     ▼
Validate Each Field
     │
     ├─ IF field empty
     │  └─ errors[] = "Field required"
     │
     ├─ IF field wrong type
     │  └─ errors[] = "Invalid type"
     │
     ├─ IF field length invalid
     │  └─ errors[] = "Must be X chars"
     │
     ├─ IF field value invalid
     │  └─ errors[] = "Invalid value"
     │
     ▼
Check if Errors Exist
     │
     ├─ YES: Display all errors
     │       └─ foreach($errors as $e) echo $e
     │       └─ Stay on form page
     │
     └─ NO: Process data
          │
          ├─ Sanitize input
          ├─ Execute action
          ├─ Return success message
          └─ Redirect to success page
```

---

## CSS Responsive Breakpoints

```
Mobile First Approach:

Base (Mobile)
└─ < 768px
   ├─ Single column layouts
   ├─ Full-width inputs
   ├─ Stacked navigation
   └─ Smaller font sizes

Tablet
└─ >= 768px
   ├─ Two column grids
   ├─ Side-by-side forms
   ├─ Horizontal navigation
   └─ Normal font sizes

Desktop
└─ >= 1024px
   ├─ Three column layouts
   ├─ Multiple column tables
   ├─ Full navigation menu
   └─ Optimized spacing
```

---

## Dark Mode Implementation

```
Light Mode (Default)
   │
   ├─ CSS Variables:
   │  ├─ --primary-color: #2563eb (blue)
   │  ├─ --light-bg: #f3f4f6 (light gray)
   │  └─ --text-color: #333 (dark)
   │
   └─ Applied to: body, cards, inputs, buttons

Toggle Button Click
   │
   ▼
toggleTheme() JavaScript Function
   │
   ├─ Check if dark-mode class exists
   │
   ├─ IF exists:
   │  ├─ Remove dark-mode class
   │  └─ localStorage.setItem('theme', 'light')
   │
   └─ ELSE:
      ├─ Add dark-mode class
      └─ localStorage.setItem('theme', 'dark')

Dark Mode (Applied)
   │
   ├─ CSS Variables:
   │  ├─ --primary-color: lighter shade
   │  ├─ --light-bg: #1f2937 (dark gray)
   │  └─ --text-color: #e5e7eb (light)
   │
   └─ Applied to: body.dark-mode elements

Page Reload
   │
   └─ Check localStorage on load
      └─ IF theme = 'dark', apply class
```

---

## CSV Export Format

```
Generated CSV File:

Date,Item Name,Category,Amount
2025-11-15,"Grocery Shopping",Food,65.50
2025-11-14,"Gas Fill-up",Transportation,45.00
2025-11-13,"Movie Tickets",Entertainment,30.00
2025-11-12,"Electric Bill",Utilities,120.00
2025-11-11,"Restaurant Dinner",Food,55.75

Total Expenses,, November 2025,$316.25

Format Details:
├─ Headers: Date, Item Name, Category, Amount
├─ Rows: One per expense
├─ Escaped: Quotes in item names
├─ Footer: Total summary
└─ Delimiter: Comma (CSV standard)
```

---

## Session Management Lifecycle

```
User Login
   │
   ▼
session_start() ← Called at page top
   │
   ├─ Check if session exists
   ├─ Load session data
   └─ Create session ID (cookie)
   │
   ▼
User::login() creates
   │
   ├─ $_SESSION['user_id'] = 5
   ├─ $_SESSION['username'] = 'demouser'
   └─ Session data saved to server
   │
   ▼
Subsequent Page Loads
   │
   ├─ session_start() called
   ├─ Session ID from cookie
   └─ $_SESSION data restored
   │
   ▼
User::isLoggedIn() checks
   │
   ├─ isset($_SESSION['user_id'])?
   ├─ YES: Allow access
   └─ NO: Redirect to login
   │
   ▼
User Logout
   │
   ├─ session_destroy()
   ├─ Delete all $_SESSION data
   ├─ Destroy session cookie
   └─ Redirect to login
```

---

## API Endpoint Reference

```
Public Pages (No Auth Required):
├─ GET  /index.php           Login/Registration form
├─ POST /index.php           Process login/register
└─ GET  /logout.php          Clear session & redirect

Protected Pages (Auth Required):
├─ GET  /dashboard.php       Main dashboard & data
├─ POST /dashboard.php       (Not used, data via class)
├─ GET  /add-expense.php     Add expense form
├─ POST /add-expense.php     Process add expense
├─ GET  /edit-expense.php    Edit form with data
├─ POST /edit-expense.php    Process update
├─ GET  /delete-expense.php  Process delete
├─ GET  /budget.php          Budget form
├─ POST /budget.php          Process budget set
└─ GET  /export.php          Download CSV file

Data Format:
├─ Input: $_POST, $_GET, form submissions
├─ Processing: Class methods (User, Expense, Budget)
├─ Output: HTML pages, CSV file, JSON arrays
└─ Database: MySQL via PDO prepared statements
```

---

**Visual Reference Guide v1.0**  
**All diagrams ASCII-based for compatibility**  
**Last Updated: November 2025**
