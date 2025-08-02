<?php
/**
 * Index/Login Page
 * 
 * This is the main entry point of the application.
 * It displays the login form and handles login form submission.
 */

// Include necessary files
require_once 'includes/session.php';
require_once 'includes/auth_functions.php';

// Redirect to dashboard if already logged in
redirectIfLoggedIn();

// Initialize variables
$error_message = '';
$success_message = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $username_or_email = sanitizeInput($_POST['usernameOrEmail'] ?? '');
    $password = $_POST['password'] ?? ''; // Don't sanitize password
    
    // Attempt login
    $login_result = loginUser($username_or_email, $password);
    
    if ($login_result['success']) {
        // Set session variables
        require_once 'includes/session.php';
        setUserSession($login_result['user']);
        
        // Redirect to dashboard or requested page
        $redirect = $_SESSION['redirect_after_login'] ?? 'dashboard.php';
        unset($_SESSION['redirect_after_login']);
        header("Location: $redirect");
        exit;
    } else {
        $error_message = $login_result['message'];
    }
}

// Check for messages from other pages
if (isset($_GET['registered']) && $_GET['registered'] === 'success') {
    $success_message = 'Registration successful! You can now login.';
}

if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $success_message = 'You have been successfully logged out.';
}

// Page title
$page_title = 'Login';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Authentication System</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-content">
            <a href="index.php" class="logo">Auth System</a>
            <ul class="nav-links">
                <li><a href="index.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="auth-container">
        <div class="auth-card">
            <div class="auth-card-header">
                <h2 class="auth-card-title">Login to Your Account</h2>
            </div>
            
            <div class="auth-card-body">
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success">
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <form id="loginForm" method="POST" action="">
                    <div class="form-group">
                        <label for="usernameOrEmail" class="form-label">Username or Email</label>
                        <input type="text" id="usernameOrEmail" name="usernameOrEmail" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div style="position: relative;">
                            <input type="password" id="password" name="password" class="form-control" required>
                            <span class="password-toggle" onclick="togglePasswordVisibility('password')">
                                <i class="fas fa-eye" id="password-toggle-icon"></i>
                            </span>
                        </div>
                    </div>
                    
                    <div id="loginError" style="display: none;" class="alert alert-danger"></div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                </form>
            </div>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>
        </div>
    </main>
    
    <!-- Scripts -->
    <script src="public/js/script.js"></script>
</body>
</html>