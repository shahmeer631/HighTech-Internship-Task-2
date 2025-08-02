<?php
/**
 * Error Page
 * 
 * This page displays custom error messages based on HTTP error codes.
 */

// Get error code from URL parameter
$error_code = filter_input(INPUT_GET, 'code', FILTER_SANITIZE_NUMBER_INT) ?? 404;

// Define error messages
$error_messages = [
    '403' => 'Access Forbidden',
    '404' => 'Page Not Found',
    '500' => 'Internal Server Error'
];

// Set default message if code not found
$error_message = $error_messages[$error_code] ?? 'Unknown Error';

// Set appropriate HTTP response code
http_response_code((int)$error_code);

// Page title
$page_title = "Error $error_code";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Authentication System</title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>
        .error-container {
            text-align: center;
            padding: 50px 0;
        }
        .error-code {
            font-size: 72px;
            color: #e74a3b;
            margin-bottom: 20px;
        }
        .error-message {
            font-size: 24px;
            margin-bottom: 30px;
        }
        .error-description {
            max-width: 500px;
            margin: 0 auto 30px;
        }
    </style>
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
    <main class="container">
        <div class="error-container">
            <div class="error-code"><?php echo $error_code; ?></div>
            <div class="error-message"><?php echo $error_message; ?></div>
            
            <div class="error-description">
                <?php if ($error_code == '404'): ?>
                    <p>The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
                <?php elseif ($error_code == '403'): ?>
                    <p>You don't have permission to access this resource.</p>
                <?php elseif ($error_code == '500'): ?>
                    <p>The server encountered an internal error and was unable to complete your request.</p>
                <?php else: ?>
                    <p>An unexpected error occurred while processing your request.</p>
                <?php endif; ?>
            </div>
            
            <a href="index.php" class="btn btn-primary">Go to Homepage</a>
        </div>
    </main>
</body>
</html>