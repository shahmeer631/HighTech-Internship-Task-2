<?php
/**
 * Dashboard Page
 * 
 * This is a protected page that can only be accessed by authenticated users.
 * It displays user information and provides access to user-specific features.
 */

// Include necessary files
require_once 'includes/session.php';
require_once 'includes/auth_functions.php';

// Require user to be logged in
requireLogin();

// Get user data
$user = getUserById($_SESSION['user_id']);

// Page title
$page_title = 'Dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Authentication System</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-content">
            <a href="dashboard.php" class="logo">Auth System</a>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="dashboard container">
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h2 class="dashboard-card-title">Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>
            </div>
            
            <div class="dashboard-card-body">
                <div class="user-info">
                    <h3>Your Account Information</h3>
                    
                    <div class="user-info-item">
                        <span class="user-info-label">Username:</span>
                        <span class="user-info-value"><?php echo htmlspecialchars($user['username']); ?></span>
                    </div>
                    
                    <div class="user-info-item">
                        <span class="user-info-label">Email:</span>
                        <span class="user-info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    
                    <div class="user-info-item">
                        <span class="user-info-label">Account Created:</span>
                        <span class="user-info-value"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
                
                <div class="dashboard-actions">
                    <h3>What would you like to do?</h3>
                    <p>This is a protected area of the website. You can only see this because you're logged in.</p>
                    <p>You can add more features to this dashboard such as:</p>
                    <ul>
                        <li>Profile management</li>
                        <li>Change password functionality</li>
                        <li>User settings</li>
                        <li>Content management</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Scripts -->
    <script src="public/js/script.js"></script>
</body>
</html>