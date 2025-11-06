// Simple Registration Form Handler

document.addEventListener('DOMContentLoaded', () => {
    // Get form elements
    const form = document.getElementById('registrationForm');
    const userType = document.getElementById('userType');

    // Add event listeners
    if (form) {
        form.addEventListener('submit', handleRegistration);
    }
    if (userType) {
        userType.addEventListener('change', toggleAdditionalFields);
    }

    // Toggle visibility of specific fields based on user type
    function toggleAdditionalFields() {
        const userTypeSelect = document.getElementById('userType');
        if (!userTypeSelect) return;

        const userType = userTypeSelect.value;
        const studentFields = document.getElementById('studentSpecificFields');
        const teacherFields = document.getElementById('teacherSpecificFields');
        const adminFields = document.getElementById('adminSpecificFields');

        // Safely hide fields
        [studentFields, teacherFields, adminFields].forEach(field => {
            if (field) {
                try {
                    field.style.display = 'none';
                } catch (e) {
                    console.log('Could not hide field:', e);
                }
            }
        });

        // Safely show relevant field
        try {
            switch (userType) {
                case '1':
                    if (adminFields) adminFields.style.display = 'block';
                    break;
                case '2':
                    if (studentFields) studentFields.style.display = 'block';
                    break;
                case '3':
                    if (teacherFields) teacherFields.style.display = 'block';
                    break;
            }
        } catch (e) {
            console.log('Error toggling fields:', e);
        }
    }

    // Handle form submission
    async function handleRegistration(e) {
        e.preventDefault();
        const formData = new FormData(e.target);

        // Basic validation
        if (formData.get('password') !== formData.get('confirmPassword')) {
            showMessage('Passwords do not match!', 'danger');
            return;
        }

        if (formData.get('password').length < 8) {
            showMessage('Password must be at least 8 characters long!', 'danger');
            return;
        }

        if (!validateEmail(formData.get('email'))) {
            showMessage('Please enter a valid email address!', 'danger');
            return;
        }

        try {
            showMessage('Registration successful! Please login.', 'success');
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 1500);
        } catch (error) {
            showMessage('Registration failed. Please try again.', 'danger');
        }
    }

    // Helper function to validate email
    function validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // Helper function to show messages
    function showMessage(message, type) {
        const alertContainer = document.getElementById('alertContainer');
        if (alertContainer) {
            alertContainer.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
        }
    }
});
