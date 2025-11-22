<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/User.php';

// Redirect to dashboard if already logged in
if (User::isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$loginMessage = '';
$loginErrors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $db = new Database();
    $user = new User($db);
    
    $result = $user->login($_POST['username'] ?? '', $_POST['password'] ?? '');
    
    if ($result['success']) {
        header('Location: dashboard.php');
        exit;
    } else {
        $loginErrors[] = $result['message'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $db = new Database();
    $user = new User($db);
    
    $result = $user->register($_POST['username'] ?? '', $_POST['password'] ?? '');
    
    if ($result['success']) {
        $loginMessage = 'Registration successful! Please log in.';
    } else {
        $loginErrors = $result['errors'];
    }
}

$currentPage = 'login';
include 'views/header.php';
?>

<header>
    <nav>
        <a href="index.php" class="logo">💰 Budget Tracker</a>
        <button class="theme-toggle" onclick="toggleTheme()">🌙</button>
    </nav>
</header>

<div class="container">
    <div class="auth-container">
        <!-- Header Section -->
        <div class="auth-header">
            <div class="auth-icon">💳</div>
            <h1>Budget Tracker</h1>
            <p>Manage your finances smartly</p>
        </div>

        <!-- Messages -->
        <?php if ($loginMessage): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($loginMessage); ?></div>
        <?php endif; ?>

        <?php if (!empty($loginErrors)): ?>
            <?php foreach ($loginErrors as $error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Auth Card -->
        <div class="auth-card">
            <!-- Tab Navigation -->
            <div class="auth-tabs">
                <button type="button" onclick="switchTab('login')" id="login-tab" class="auth-tab active">
                    <span class="tab-icon">🔐</span>
                    Login
                </button>
                <button type="button" onclick="switchTab('register')" id="register-tab" class="auth-tab">
                    <span class="tab-icon">✨</span>
                    Register
                </button>
            </div>

            <!-- Login Form -->
            <div id="login-form" class="auth-form active">
                <h2>Welcome Back</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="username">
                            <span class="label-icon">👤</span>
                            Username
                        </label>
                        <input type="text" id="username" name="username" placeholder="Enter your username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">
                            <span class="label-icon">🔒</span>
                            Password
                        </label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" name="login" class="btn-primary" style="width: 100%;">
                        Login Now
                    </button>
                </form>
            </div>

            <!-- Register Form -->
            <div id="register-form" class="auth-form">
                <h2>Create Account</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="reg_username">
                            <span class="label-icon">👤</span>
                            Username
                        </label>
                        <input type="text" id="reg_username" name="username" placeholder="Choose a username" required>
                    </div>
                    <div class="form-group">
                        <label for="reg_password">
                            <span class="label-icon">🔒</span>
                            Password
                        </label>
                        <small>Minimum 6 characters</small>
                        <input type="password" id="reg_password" name="password" placeholder="Create a password" required>
                    </div>
                    <button type="submit" name="register" class="btn-success" style="width: 100%;">
                        Create Account
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="auth-footer">
                <p>Demo account: <strong>demouser</strong> / <strong>password123</strong></p>
            </div>
        </div>
    </div>
</div>

<style>
/* Auth Container Styles */
.auth-container {
    max-width: 420px;
    margin: 2rem auto;
    padding: 0 1rem;
}

.auth-header {
    text-align: center;
    margin-bottom: 2rem;
}

.auth-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
}

.auth-header h1 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.auth-header p {
    color: var(--text-light);
    font-size: 1rem;
}

/* Auth Card */
.auth-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(37, 99, 235, 0.1);
    overflow: hidden;
    border: 1px solid rgba(37, 99, 235, 0.1);
}

body.dark-mode .auth-card {
    background: linear-gradient(135deg, #2d3748, #1a202c);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(96, 165, 250, 0.2);
}

/* Auth Tabs */
.auth-tabs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    border-bottom: 2px solid var(--border-color);
    background-color: var(--light-bg);
}

body.dark-mode .auth-tabs {
    background-color: rgba(0, 0, 0, 0.2);
    border-bottom-color: rgba(96, 165, 250, 0.1);
}

.auth-tab {
    padding: 1rem;
    background: none;
    border: none;
    cursor: pointer;
    font-weight: 600;
    color: var(--text-light);
    transition: all 0.3s ease;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.auth-tab.active {
    color: var(--primary-color);
}

.auth-tab.active::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
    border-radius: 2px 2px 0 0;
}

body.dark-mode .auth-tab.active {
    color: #60a5fa;
}

.auth-tab:hover {
    background-color: rgba(37, 99, 235, 0.05);
}

body.dark-mode .auth-tab:hover {
    background-color: rgba(96, 165, 250, 0.1);
}

.tab-icon {
    font-size: 1.1rem;
}

/* Auth Forms */
.auth-form {
    padding: 2rem;
    display: none;
}

.auth-form.active {
    display: block;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.auth-form h2 {
    margin-bottom: 1.5rem;
    color: var(--primary-color);
    text-align: center;
}

body.dark-mode .auth-form h2 {
    color: #60a5fa;
}

.auth-form .form-group {
    margin-bottom: 1.25rem;
}

.auth-form label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
    font-weight: 600;
    color: inherit;
}

.label-icon {
    font-size: 1rem;
}

.auth-form input {
    border: 2px solid var(--border-color);
    transition: all 0.3s ease;
}

.auth-form input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

body.dark-mode .auth-form input:focus {
    box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.2);
}

.auth-form small {
    display: block;
    color: var(--text-light);
    margin-top: 0.25rem;
    font-size: 0.85rem;
}

/* Auth Footer */
.auth-footer {
    padding: 1.5rem 2rem;
    background-color: var(--light-bg);
    border-top: 1px solid var(--border-color);
    text-align: center;
    font-size: 0.9rem;
    color: var(--text-light);
}

body.dark-mode .auth-footer {
    background-color: rgba(0, 0, 0, 0.2);
    border-top-color: rgba(96, 165, 250, 0.1);
}

.auth-footer p {
    margin: 0;
}

.auth-footer strong {
    color: var(--primary-color);
    font-weight: 600;
}

body.dark-mode .auth-footer strong {
    color: #60a5fa;
}

/* Button Styles */
.btn-primary, .btn-success {
    transition: all 0.3s ease;
    font-weight: 600;
    padding: 0.875rem 1.5rem;
    border-radius: 6px;
}

.btn-primary:hover, .btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
}

/* Responsive */
@media (max-width: 480px) {
    .auth-container {
        margin: 1rem auto;
    }

    .auth-header h1 {
        font-size: 1.5rem;
    }

    .auth-card {
        border-radius: 8px;
    }

    .auth-form {
        padding: 1.5rem;
    }

    .auth-tab {
        padding: 0.75rem;
        font-size: 0.9rem;
    }

    .tab-icon {
        display: none;
    }
}
</style>

<script>
function switchTab(tab) {
    // Hide both forms
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const loginTab = document.getElementById('login-tab');
    const registerTab = document.getElementById('register-tab');

    loginForm.classList.remove('active');
    registerForm.classList.remove('active');
    loginTab.classList.remove('active');
    registerTab.classList.remove('active');

    // Show selected form
    if (tab === 'login') {
        loginForm.classList.add('active');
        loginTab.classList.add('active');
    } else {
        registerForm.classList.add('active');
        registerTab.classList.add('active');
    }
}
</script>

<?php include 'views/footer.php'; ?>
