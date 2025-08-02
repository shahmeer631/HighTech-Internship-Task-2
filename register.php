<?php
/**
 * Registration Page
 * 
 * This page displays the registration form and handles form submission.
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
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? ''; // Don't sanitize password
    $confirm_password = $_POST['confirmPassword'] ?? ''; // Don't sanitize password
    
    // Check if passwords match
    if ($password !== $confirm_password) {
        $error_message = 'Passwords do not match';
    } else {
        // Attempt to register user
        $register_result = registerUser($username, $email, $password);
        
        if ($register_result['success']) {
            // Redirect to login page with success message
            header('Location: index.php?registered=success');
            exit;
        } else {
            $error_message = $register_result['message'];
        }
    }
}

// Page title
$page_title = 'Register';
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
                <h2 class="auth-card-title">Create an Account</h2>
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
                
                <form id="registerForm" method="POST" action="">
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div style="position: relative;">
                            <input type="password" id="password" name="password" class="form-control" required>
                            <span class="password-toggle" onclick="togglePasswordVisibility('password')">
                                <i class="fas fa-eye" id="password-toggle-icon"></i>
                            </span>
                        </div>
                        <small class="form-text text-muted">Password must be at least 8 characters long and contain uppercase, lowercase, number, and special character.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <div style="position: relative;">
                            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
                            <span class="password-toggle" onclick="togglePasswordVisibility('confirmPassword')">
                                <i class="fas fa-eye" id="confirmPassword-toggle-icon"></i>
                            </span>
                        </div>
                    </div>
                    
                    <div id="registerError" style="display: none;" class="alert alert-danger"></div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Register</button>
                </form>
            </div>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="index.php">Login here</a></p>
            </div>
        </div>
    </main>
    
    <!-- Scripts -->
    <script src="public/js/script.js"></script>
</body>
</html>