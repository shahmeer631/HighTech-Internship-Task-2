# User Authentication System using PHP & MySQL

A secure web-based authentication system built with PHP and MySQL that allows users to register, login, logout, and access a protected dashboard.

## Features

- User registration with validation
- Secure password hashing using PHP's password_hash() function
- Login with validation and session handling
- Logout functionality
- Protected dashboard page (only accessible when logged in)
- Error handling (wrong password, email already registered, etc.)
- Input validation & sanitization
- SQL Injection prevention using prepared statements

## Project Structure

```
/
├── config/
│   └── database.php       # Database connection configuration
├── includes/
│   ├── auth_functions.php # Authentication helper functions
│   └── session.php        # Session management functions
├── public/
│   ├── css/
│   │   └── style.css      # Stylesheet for the application
│   └── js/
│       └── script.js      # JavaScript for client-side validation
├── index.php              # Landing page with login form
├── register.php           # User registration page
├── login.php              # User login processing
├── logout.php             # User logout processing
├── dashboard.php          # Protected dashboard page
└── README.md              # Project documentation
```

## Setup Instructions

1. **Database Setup**

   - Create a MySQL database named `auth_system`
   - Import the SQL file from `database/auth_system.sql` or run the following SQL commands:

   ```sql
   CREATE TABLE users (
     id INT AUTO_INCREMENT PRIMARY KEY,
     username VARCHAR(50) NOT NULL UNIQUE,
     email VARCHAR(100) NOT NULL UNIQUE,
     password VARCHAR(255) NOT NULL,
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

2. **Configuration**

   - Update the database connection details in `config/database.php`

3. **Web Server Setup**

   - Place the project folder in your web server's document root (e.g., htdocs for XAMPP)
   - Start your web server and MySQL service
   - Access the application through your browser: `http://localhost/auth_system`

## Implementation Details

### Security Measures

- **Password Security**: All passwords are hashed using PHP's `password_hash()` function with the DEFAULT_BCRYPT algorithm
- **SQL Injection Prevention**: All database queries use prepared statements
- **Input Validation**: User inputs are validated and sanitized using `filter_input()` and other PHP sanitization functions
- **Session Security**: Sessions are managed securely with proper session regeneration on login/logout

### Authentication Flow

1. **Registration**:
   - User submits registration form
   - System validates input and checks for existing username/email
   - Password is hashed and stored in the database
   - User is redirected to login page

2. **Login**:
   - User submits login form
   - System validates credentials against the database
   - On successful login, a session is created and user is redirected to dashboard
   - On failed login, appropriate error message is displayed

3. **Dashboard Access**:
   - Every request to dashboard.php checks for valid session
   - Unauthorized users are redirected to the login page

4. **Logout**:
   - User session is destroyed
   - User is redirected to the login page

## Future Enhancements

- Remember Me functionality using cookies
- Email verification after registration
- Password reset functionality
- User profile management
- Two-factor authentication"# HighTech-Internship-Task-2" 
