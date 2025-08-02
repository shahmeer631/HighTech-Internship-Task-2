-- Database: `auth_system`
-- This SQL file creates the necessary database and tables for the authentication system

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `auth_system`;

-- Use the auth_system database
USE `auth_system`;

-- Create users table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add indexes for faster lookups
CREATE INDEX IF NOT EXISTS `idx_username` ON `users` (`username`);
CREATE INDEX IF NOT EXISTS `idx_email` ON `users` (`email`);

-- Sample user for testing (password: Test@123)
-- INSERT INTO `users` (`username`, `email`, `password`) VALUES
-- ('testuser', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
