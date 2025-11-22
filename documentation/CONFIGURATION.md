# Budget & Expense Tracker Configuration Guide

## Quick Start Checklist

- [ ] XAMPP/WAMP installed and running
- [ ] PHP 7.4+ with MySQL support enabled
- [ ] MySQL service running
- [ ] phpMyAdmin accessible
- [ ] Database imported successfully
- [ ] Config file paths verified
- [ ] Application accessible at http://localhost/Abanto/

## Environment Variables Configuration

If you need to use environment-specific configuration, update `config/Database.php`:

```php
<?php
// For Local Development
class Database {
    private $host = 'localhost';
    private $db_name = 'budget_tracker';
    private $user = 'root';
    private $password = '';  // Leave empty for XAMPP default
    // ... rest of code
}
?>
```

## Database Connection Test

Create a test file `test-connection.php` in the root directory:

```php
<?php
require_once 'config/Database.php';

$db = new Database();
$conn = $db->connect();

if ($conn) {
    echo "✅ Database connection successful!";
    echo "<br>Host: " . $_ENV['DB_HOST'] ?? 'localhost';
    echo "<br>Database: " . $_ENV['DB_NAME'] ?? 'budget_tracker';
} else {
    echo "❌ Database connection failed!";
}
?>
```

Then access: `http://localhost/Abanto/test-connection.php`

Delete this file after testing for security.

## PHP Configuration Requirements

Verify these settings in your `php.ini`:

```ini
; Display errors during development
display_errors = On
error_reporting = E_ALL

; Session settings
session.use_cookies = 1
session.cookie_httponly = 1
session.gc_maxlifetime = 1440  ; 24 minutes

; File uploads (for future receipt feature)
file_uploads = On
upload_max_filesize = 20M
post_max_size = 20M

; Default timezone
date.timezone = "UTC"
```

## MySQL Configuration

### User & Permissions

For production, create a dedicated MySQL user:

```sql
-- Create user
CREATE USER 'budget_user'@'localhost' IDENTIFIED BY 'secure_password_here';

-- Grant permissions
GRANT ALL PRIVILEGES ON budget_tracker.* TO 'budget_user'@'localhost';
FLUSH PRIVILEGES;
```

Then update `config/Database.php`:

```php
private $user = 'budget_user';
private $password = 'secure_password_here';
```

## Directory Structure Verification

After extraction, verify this structure exists:

```
C:\xampp\htdocs\Abanto\
├── config\
│   └── Database.php
├── classes\
│   ├── User.php
│   ├── Expense.php
│   └── Budget.php
├── public\
│   └── js\
│       └── main.js
├── views\
│   ├── header.php
│   └── footer.php
├── uploads\
├── index.php
├── dashboard.php
├── add-expense.php
├── edit-expense.php
├── delete-expense.php
├── budget.php
├── export.php
├── logout.php
├── budget_tracker.sql
└── README.md
```

## Common Issues & Solutions

### Issue 1: "Class 'Database' Not Found"
**Cause:** Incorrect require_once path
**Fix:** Check your file paths use correct slashes:
```php
// Windows
require_once 'config/Database.php';

// Not this:
require_once 'config\\Database.php';
```

### Issue 2: "Access Denied for User"
**Cause:** Wrong MySQL credentials
**Fix:** Update `config/Database.php` with correct username/password

### Issue 3: Table Not Found
**Cause:** SQL file not imported
**Fix:** 
- Go to phpMyAdmin
- Select budget_tracker database
- Go to Import tab
- Upload budget_tracker.sql
- Click Import

### Issue 4: Session Issues
**Cause:** Session save path not writable
**Fix:** Check php.ini session.save_path and ensure permissions

## Performance Tuning

### For Better Query Performance

The SQL file includes these indexes:
```sql
ALTER TABLE expenses ADD INDEX idx_user_date (user_id, expense_date);
ALTER TABLE expenses ADD INDEX idx_user_category_date (user_id, category, expense_date);
```

These are automatically created when importing the SQL file.

## Security Configuration

### Recommended .htaccess (if using Apache)

Create `.htaccess` in root directory:

```apache
# Block direct access to sensitive files
<FilesMatch "\.(php|sql)$">
    <IfModule mod_version.c>
        <IfVersion >= 2.4>
            Require all denied
        </IfVersion>
        <IfVersion < 2.4>
            Order allow,deny
            Deny from all
        </IfVersion>
    </IfModule>
</FilesMatch>

# Allow access to specific files
<FilesMatch "^(index|dashboard|add-expense|edit-expense|budget|export|logout)\.php$">
    <IfModule mod_version.c>
        <IfVersion >= 2.4>
            Require all granted
        </IfVersion>
        <IfVersion < 2.4>
            Order allow,deny
            Allow from all
        </IfVersion>
    </IfModule>
</FilesMatch>
```

### Session Security Settings (php.ini)

```ini
session.use_cookies = 1
session.use_only_cookies = 1
session.cookie_httponly = 1
session.cookie_secure = 0  ; Set to 1 if using HTTPS
session.cookie_samesite = Lax
```

## Backup & Recovery

### Backup Database

From Command Line:
```bash
mysqldump -u root -p budget_tracker > backup_budget_tracker.sql
```

From phpMyAdmin:
1. Select budget_tracker database
2. Go to Export tab
3. Click Go

### Restore Database

From Command Line:
```bash
mysql -u root -p budget_tracker < backup_budget_tracker.sql
```

From phpMyAdmin:
1. Select database or create new
2. Go to Import tab
3. Upload SQL file
4. Click Import

## Monitoring & Logging

### Enable Error Logging

In `config/Database.php`, update catch block:

```php
catch (PDOException $e) {
    error_log('Database Error: ' . $e->getMessage());
    echo 'Connection Error: ' . $e->getMessage();
}
```

### Check PHP Error Log

Location depends on php.ini configuration:
- Windows: `C:\xampp\php\logs\php_error.log`
- Linux: `/var/log/php_errors.log`

## Production Deployment

When moving to production:

1. **Update Database Credentials**
   - Change root password
   - Create dedicated user
   - Update config/Database.php

2. **Security Headers**
   - Add to views/header.php:
   ```php
   header('X-Frame-Options: SAMEORIGIN');
   header('X-Content-Type-Options: nosniff');
   header('X-XSS-Protection: 1; mode=block');
   ```

3. **HTTPS Setup**
   - Install SSL certificate
   - Set session.cookie_secure = 1 in php.ini

4. **File Permissions**
   ```bash
   chmod 755 uploads/
   chmod 644 *.php
   chmod 644 config/Database.php
   chmod 755 views/
   ```

5. **Error Reporting**
   - Set display_errors = Off
   - Set error_reporting = E_ALL
   - Log errors to file

## Troubleshooting Commands

### Test PHP
```bash
php --version
php -m  # Check loaded modules
```

### Test MySQL Connection
```bash
mysql -u root -p budget_tracker -e "SELECT 1;"
```

### Check XAMPP Services
```bash
netstat -ano | findstr :80      # Apache on port 80
netstat -ano | findstr :3306    # MySQL on port 3306
```

## Support Resources

- PHP Documentation: https://www.php.net/manual/
- MySQL Documentation: https://dev.mysql.com/doc/
- PDO Guide: https://www.php.net/manual/en/book.pdo.php
- XAMPP Support: https://www.apachefriends.org/

---

**Configuration Last Updated:** November 2025  
**Compatibility:** PHP 7.4+, MySQL 5.7+, Apache 2.4+
