<?php
/**
 * Session Management Functions
 * 
 * This file contains functions for secure session management including
 * starting sessions, checking login status, and destroying sessions.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    // Set secure session parameters
    ini_set('session.use_only_cookies', 1);
    ini_set('session.use_strict_mode', 1);
    
    // Set session cookie parameters for better security
    session_set_cookie_params([
        'lifetime' => 3600,      // 1 hour
        'path' => '/',
        'domain' => '',          // Current domain
        'secure' => true,        // Only transmit over HTTPS
        'httponly' => true,      // Not accessible via JavaScript
        'samesite' => 'Lax'      // Protects against CSRF
    ]);
    
    session_start();
    
    // Regenerate session ID periodically to prevent session fixation
    if (!isset($_SESSION['last_regeneration'])) {
        regenerateSessionId();
    } else {
        // Regenerate session ID every 30 minutes
        $interval = 30 * 60;
        if (time() - $_SESSION['last_regeneration'] >= $interval) {
            regenerateSessionId();
        }
    }
}

/**
 * Regenerates the session ID
 * 
 * @return void
 */
function regenerateSessionId() {
    // Regenerate session ID
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

/**
 * Checks if user is logged in
 * 
 * @return bool Returns true if user is logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Sets user session data after successful login
 * 
 * @param array $user User data from database
 * @return void
 */
function setUserSession($user) {
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['last_regeneration'] = time();
    $_SESSION['logged_in'] = true;
}

/**
 * Destroys the session and logs out the user
 * 
 * @return void
 */
function logoutUser() {
    // Unset all session variables
    $_SESSION = [];
    
    // Delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
}

/**
 * Redirects non-authenticated users to login page
 * 
 * @param string $redirect_url URL to redirect to if not logged in
 * @return void
 */
function requireLogin($redirect_url = 'index.php') {
    if (!isLoggedIn()) {
        // Store the requested URL for redirection after login
        if (!empty($_SERVER['REQUEST_URI']) && $_SERVER['REQUEST_URI'] !== '/login.php') {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        }
        
        header("Location: $redirect_url");
        exit;
    }
}

/**
 * Redirects authenticated users away from login/register pages
 * 
 * @param string $redirect_url URL to redirect to if logged in
 * @return void
 */
function redirectIfLoggedIn($redirect_url = 'dashboard.php') {
    if (isLoggedIn()) {
        header("Location: $redirect_url");
        exit;
    }
}
?>