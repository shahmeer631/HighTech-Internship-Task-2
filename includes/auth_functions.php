<?php
/**
 * Authentication Functions
 * 
 * This file contains functions for user authentication, registration,
 * and input validation/sanitization.
 */

// Include database connection
require_once __DIR__ . '/../config/database.php';

/**
 * Registers a new user
 * 
 * @param string $username The username
 * @param string $email The email address
 * @param string $password The password
 * @return array Returns status and message
 */
function registerUser($username, $email, $password) {
    // Validate input
    $errors = validateRegistrationInput($username, $email, $password);
    if (!empty($errors)) {
        return [
            'success' => false,
            'message' => $errors[0] // Return first error
        ];
    }
    
    // Get database connection
    $conn = getDbConnection();
    
    // Check if username or email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $stmt->close();
        closeDbConnection($conn);
        return [
            'success' => false,
            'message' => 'Username or email already exists'
        ];
    }
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);
    
    if ($stmt->execute()) {
        $stmt->close();
        closeDbConnection($conn);
        return [
            'success' => true,
            'message' => 'Registration successful! You can now login.'
        ];
    } else {
        $stmt->close();
        closeDbConnection($conn);
        return [
            'success' => false,
            'message' => 'Registration failed: ' . $conn->error
        ];
    }
}

/**
 * Authenticates a user
 * 
 * @param string $username_or_email The username or email
 * @param string $password The password
 * @return array Returns user data if login successful, or error message
 */
function loginUser($username_or_email, $password) {
    // Validate input
    if (empty($username_or_email) || empty($password)) {
        return [
            'success' => false,
            'message' => 'Please enter both username/email and password'
        ];
    }
    
    // Get database connection
    $conn = getDbConnection();
    
    // Prepare SQL statement to find user by username or email
    $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username_or_email, $username_or_email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            $stmt->close();
            closeDbConnection($conn);
            
            // Remove password from user array before returning
            unset($user['password']);
            
            return [
                'success' => true,
                'user' => $user,
                'message' => 'Login successful'
            ];
        } else {
            $stmt->close();
            closeDbConnection($conn);
            return [
                'success' => false,
                'message' => 'Invalid password'
            ];
        }
    } else {
        $stmt->close();
        closeDbConnection($conn);
        return [
            'success' => false,
            'message' => 'User not found'
        ];
    }
}

/**
 * Validates registration input
 * 
 * @param string $username The username
 * @param string $email The email address
 * @param string $password The password
 * @return array Returns array of error messages, empty if no errors
 */
function validateRegistrationInput($username, $email, $password) {
    $errors = [];
    
    // Validate username
    if (empty($username)) {
        $errors[] = 'Username is required';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $errors[] = 'Username must be between 3 and 50 characters';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username can only contain letters, numbers, and underscores';
    }
    
    // Validate email
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    // Validate password
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long';
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one uppercase letter';
    } elseif (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lowercase letter';
    } elseif (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one number';
    } elseif (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = 'Password must contain at least one special character';
    }
    
    return $errors;
}

/**
 * Sanitizes user input
 * 
 * @param string $input The input to sanitize
 * @return string The sanitized input
 */
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $input;
}

/**
 * Gets user data by ID
 * 
 * @param int $user_id The user ID
 * @return array|false Returns user data or false if not found
 */
function getUserById($user_id) {
    // Get database connection
    $conn = getDbConnection();
    
    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT id, username, email, created_at FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $stmt->close();
        closeDbConnection($conn);
        return $user;
    } else {
        $stmt->close();
        closeDbConnection($conn);
        return false;
    }
}
?>