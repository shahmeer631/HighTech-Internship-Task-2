/**
 * Client-side validation for authentication forms
 */

/**
 * Toggles password visibility between text and password type
 * 
 * @param {string} inputId The ID of the password input field
 */
function togglePasswordVisibility(inputId) {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(inputId + '-toggle-icon');
    
    if (passwordInput && toggleIcon) {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
        console.log('Toggle password visibility for', inputId, 'Type now:', passwordInput.type);
    } else {
        console.error('Could not find password input or toggle icon for', inputId);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Get form elements
    const registerForm = document.getElementById('registerForm');
    const loginForm = document.getElementById('loginForm');
    
    // Register form validation
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            // Get form fields
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            let isValid = true;
            let errorMessage = '';
            
            // Validate username
            if (username === '') {
                errorMessage = 'Username is required';
                isValid = false;
            } else if (username.length < 3 || username.length > 50) {
                errorMessage = 'Username must be between 3 and 50 characters';
                isValid = false;
            } else if (!/^[a-zA-Z0-9_]+$/.test(username)) {
                errorMessage = 'Username can only contain letters, numbers, and underscores';
                isValid = false;
            }
            
            // Validate email
            if (email === '') {
                errorMessage = 'Email is required';
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                errorMessage = 'Invalid email format';
                isValid = false;
            }
            
            // Validate password
            if (password === '') {
                errorMessage = 'Password is required';
                isValid = false;
            } else if (password.length < 8) {
                errorMessage = 'Password must be at least 8 characters long';
                isValid = false;
            } else if (!/[A-Z]/.test(password)) {
                errorMessage = 'Password must contain at least one uppercase letter';
                isValid = false;
            } else if (!/[a-z]/.test(password)) {
                errorMessage = 'Password must contain at least one lowercase letter';
                isValid = false;
            } else if (!/[0-9]/.test(password)) {
                errorMessage = 'Password must contain at least one number';
                isValid = false;
            } else if (!/[^A-Za-z0-9]/.test(password)) {
                errorMessage = 'Password must contain at least one special character';
                isValid = false;
            }
            
            // Validate password confirmation
            if (password !== confirmPassword) {
                errorMessage = 'Passwords do not match';
                isValid = false;
            }
            
            // Show error message if validation fails
            if (!isValid) {
                e.preventDefault();
                showError(errorMessage, 'registerError');
            }
        });
    }
    
    // Login form validation
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            // Get form fields
            const usernameOrEmail = document.getElementById('usernameOrEmail').value.trim();
            const password = document.getElementById('password').value;
            
            let isValid = true;
            let errorMessage = '';
            
            // Validate username/email
            if (usernameOrEmail === '') {
                errorMessage = 'Username or email is required';
                isValid = false;
            }
            
            // Validate password
            if (password === '') {
                errorMessage = 'Password is required';
                isValid = false;
            }
            
            // Show error message if validation fails
            if (!isValid) {
                e.preventDefault();
                showError(errorMessage, 'loginError');
            }
        });
    }
    
    /**
     * Shows an error message in the specified element
     * 
     * @param {string} message The error message to display
     * @param {string} elementId The ID of the element to display the error in
     */
    function showError(message, elementId) {
        const errorElement = document.getElementById(elementId);
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.style.display = 'block';
            
            // Hide error after 5 seconds
            setTimeout(function() {
                errorElement.style.display = 'none';
            }, 5000);
        }
    }
});