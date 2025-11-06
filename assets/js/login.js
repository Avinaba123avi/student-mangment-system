// Student Management System - Login JavaScript

// DOM Elements
const loginForm = document.getElementById('loginForm');
const emailInput = document.getElementById('email');
const passwordInput = document.getElementById('password');
const userTypeSelect = document.getElementById('userType');
const togglePasswordBtn = document.getElementById('togglePassword');
const rememberMeCheckbox = document.getElementById('rememberMe');

console.log(passwordInput);
console.log(userTypeSelect);

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    // Check if user is already logged in
    const currentUser = localStorage.getItem('currentUser');
    if (currentUser) {
        const user = JSON.parse(currentUser);
        redirectToDashboard(user.userType);
    }

    // Add event listeners
    setupEventListeners();
    
    // Load remembered credentials
    loadRememberedCredentials();
});

// Setup event listeners
function setupEventListeners() {
    // Login form submission
    loginForm.addEventListener('submit', handleLogin);
    
    // Password toggle
    togglePasswordBtn.addEventListener('click', togglePasswordVisibility);
    
    // Auto-fill user type based on email
    emailInput.addEventListener('blur', autoFillUserType);
    
    // Remember me functionality
    rememberMeCheckbox.addEventListener('change', handleRememberMe);
}

// Handle login form submission
async function handleLogin(e) {
    e.preventDefault();
    
    const email = emailInput.value.trim();
    const password = passwordInput.value;
    const userType = userTypeSelect.value;
    
    console.log('Attempting login with:', {
        email,
        userType,
        formData: Object.fromEntries(new FormData(loginForm))
    });
    
    // Validate form
    if (!validateForm(email, password, userType)) {
        return;
    }
    
    // Show loading state
    showLoadingState();
    
    try {
        const formData = new FormData(loginForm);
        const response = await fetch('login.php', {
            method: 'POST',
            body: formData
        });
        
        // Check if we were redirected
        if (response.redirected) {
            window.location.href = response.url;
            return;
        }

        // If not redirected, get the error message
        const text = await response.text();
        console.log('Server response:', text);

        // Show the specific error message from the server
        showErrorMessage(text || 'Invalid credentials. Please try again.');
        hideLoadingState();
    } catch (error) {
        console.error('Login error:', error);
        showErrorMessage('An error occurred during login');
        hideLoadingState();
    }
}


// Validate form inputs
function validateForm(email, password, userType) {
    clearErrorMessages();
    
    if (!email) {
        showErrorMessage('Email is required');
        return false;
    }
    
    if (!password) {
        showErrorMessage('Password is required');
        return false;
    }
    
    if (!userType) {
        showErrorMessage('Please select a user type');
        return false;
    }
    
    return true;
}

// Store session info if needed
function storeLoginInfo(email, userType) {
    if (rememberMeCheckbox.checked) {
        localStorage.setItem('rememberedCredentials', JSON.stringify({
            email: email,
            userType: userType
        }));
    }
}

// Store user session
function storeUserSession(user) {
    localStorage.setItem('currentUser', JSON.stringify(user));
    
    // Store remember me data if checked
    if (rememberMeCheckbox.checked) {
        localStorage.setItem('rememberedCredentials', JSON.stringify({
            email: user.email,
            userType: user.userType
        }));
    } else {
        localStorage.removeItem('rememberedCredentials');
    }
}

// Redirect to appropriate dashboard
function redirectToDashboard(userType) {
    switch (userType) {
        case '2':
            window.location.href = 'student.php';
            break;
        case '3':
            window.location.href = 'teacher.php';
            break;
        case '1':
            window.location.href = 'admin.php';
            break;
        default:
            console.error('Invalid user type:', userType);
    }
}

// Toggle password visibility
function togglePasswordVisibility() {
    const type = passwordInput.type === 'password' ? 'text' : 'password';
    passwordInput.type = type;
    
    const icon = togglePasswordBtn.querySelector('i');
    icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}

// Auto-fill user type based on email
function autoFillUserType() {
    // Left empty as demo users were removed
}

// Handle remember me checkbox
function handleRememberMe() {
    if (!rememberMeCheckbox.checked) {
        localStorage.removeItem('rememberedCredentials');
    }
}

// Load remembered credentials
function loadRememberedCredentials() {
    const remembered = localStorage.getItem('rememberedCredentials');
    
    if (remembered) {
        const credentials = JSON.parse(remembered);
        emailInput.value = credentials.email;
        userTypeSelect.value = credentials.userType;
        rememberMeCheckbox.checked = true;
    }
}

// Show/hide loading state
function showLoadingState() {
    const submitBtn = loginForm.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<div class="spinner-border spinner-border-sm me-2"></div>Signing In...';
}

function hideLoadingState() {
    const submitBtn = loginForm.querySelector('button[type="submit"]');
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i>Sign In';
}

// Show error message
function showErrorMessage(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-danger alert-dismissible fade show';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Remove any existing alerts
    document.querySelectorAll('.alert').forEach(alert => alert.remove());
    
    // Insert alert before the form
    loginForm.parentNode.insertBefore(alertDiv, loginForm);
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => alertDiv.remove(), 5000);
}

// Clear error messages
function clearErrorMessages() {
    document.querySelectorAll('.alert').forEach(alert => alert.remove());
}

// Show alert message
function showAlert(message, type) {
    // Remove existing alerts
    const existingAlert = document.querySelector('.alert');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    // Create new alert
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert alert before the form
    loginForm.parentNode.insertBefore(alertDiv, loginForm);
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Show field error
function showFieldError(field, message) {
    // Remove existing error
    const existingError = field.parentNode.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }
    
    // Add error class to field
    field.classList.add('is-invalid');
    
    // Create error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message invalid-feedback';
    errorDiv.textContent = message;
    
    // Insert error message after the field
    field.parentNode.appendChild(errorDiv);
}

// Clear error messages
function clearErrorMessages() {
    // Remove all error messages
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach(error => error.remove());
    
    // Remove invalid class from fields
    const invalidFields = document.querySelectorAll('.is-invalid');
    invalidFields.forEach(field => field.classList.remove('is-invalid'));
}

// Validate email format
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Utility function to format date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Export functions for use in other modules
window.SMSAuth = {
    storeUserSession,
    redirectToDashboard,
    formatDate
}; 