<?php
/**
 * Logout Page
 * 
 * This page handles user logout by destroying the session
 * and redirecting to the login page.
 */

// Include session management
require_once 'includes/session.php';

// Logout the user
logoutUser();

// Redirect to login page with success message
header('Location: index.php?logout=success');
exit;
?>