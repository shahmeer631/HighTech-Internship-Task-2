<?php
/**
 * Database Configuration File
 * 
 * This file contains the database connection parameters and establishes
 * a connection to the MySQL database.
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Change this to your MySQL username
define('DB_PASS', ''); // Change this to your MySQL password
define('DB_NAME', 'auth_system');

/**
 * Establishes a connection to the database
 * 
 * @return mysqli|false Returns a mysqli connection object or false on failure
 */
function getDbConnection() {
    // Create connection
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

/**
 * Closes the database connection
 * 
 * @param mysqli $conn The database connection to close
 * @return void
 */
function closeDbConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}
?>