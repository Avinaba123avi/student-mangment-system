<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .user-type-cards {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .user-type-card {
            flex: 1;
            text-align: center;
            padding: 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
            border: 2px solid transparent;
        }
        .user-type-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .user-type-card.active {
            background: #e7f1ff;
            border-color: #0d6efd;
            color: #0d6efd;
        }
        .user-type-card i {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        /* Form validation styles */
        .was-validated .form-control:invalid:focus,
        .was-validated .form-select:invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
        }
        
        .was-validated .form-control:valid:focus,
        .was-validated .form-select:valid:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }
        
        /* Loading spinner animation */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .fa-spin {
            animation: spin 1s linear infinite;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row min-vh-100">
            <!-- Left Side - Image/Info -->
            <div class="col-lg-6 d-none d-lg-block bg-primary position-relative">
                <div class="overlay"></div>
                <div class="position-absolute top-50 start-50 translate-middle text-white text-center">
                    <h1 class="display-4 fw-bold mb-4">
                        <i class="fas fa-graduation-cap me-3"></i>
                        Student Management System
                    </h1>
                    <p class="lead mb-4">Efficiently manage students, teachers, and administrative tasks</p>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <h5>Student Portal</h5>
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-chalkboard-teacher fa-3x mb-3"></i>
                            <h5>Teacher Dashboard</h5>
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-user-shield fa-3x mb-3"></i>
                            <h5>Admin Panel</h5>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Login Form -->
            <div class="col-lg-6 d-flex align-items-center justify-content-center">
                <div class="w-100 max-w-md">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">Welcome Back</h2>
                        <p class="text-muted">Please sign in to your account</p>
                    </div>
                    
                    <?php
                    session_start();
                    if(isset($_SESSION['message'])) {
                        echo '<div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                ' . $_SESSION['message'] . '
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>';
                        unset($_SESSION['message']);
                    }
                    ?>
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                           
                            <form id="loginForm" action="login.php" method="POST">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="userType" class="form-label">Login As</label>
                                    <select class="form-select" id="userType" name="userType" required>
                                        <option value="">Select user type</option>
                                        <option value="3">Student</option>
                                        <option value="2">Teacher</option>
                                        <option value="1">Administrator</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">
                                        Remember me
                                    </label>
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    Sign In
                                </button>
                                
                                <div class="text-center mb-3">
                                    <button type="button" class="btn btn-success w-100 py-2" data-bs-toggle="modal" data-bs-target="#registrationModal">
                                        <i class="fas fa-user-plus me-2"></i>
                                        Create New Account
                                    </button>
                                </div>
                                
                                <div class="text-center">
                                    <a href="#" class="text-decoration-none">Forgot Password?</a>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Login form footer -->
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Modal -->
    <div class="modal fade" id="registrationModal" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="registrationModalLabel">
                        <i class="fas fa-user-plus me-2"></i>
                        Create New Account
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Alert Container -->
                    <div id="registrationAlerts" class="mb-3">
                            <?php
                            //session_start();
                            if(isset($_SESSION['regmessage'])) {
                                echo '<div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                        ' . $_SESSION['regmessage'] . '
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>';
                                unset($_SESSION['regmessage']);
                            }
                            ?>
                    </div>
                    <div id="alertContainer" class="mb-3"></div>

                    <!-- User Type Selection Cards -->
                    <div class="user-type-cards mb-4">
                        <div class="user-type-card" data-value="3">
                            <i class="fas fa-user-graduate"></i>
                            <h5>Student</h5>
                            <p class="mb-0 small">Join as a student</p>
                        </div>
                        <div class="user-type-card" data-value="2">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <h5>Teacher</h5>
                            <p class="mb-0 small">Join as a teacher</p>
                        </div>
                        <div class="user-type-card" data-value="1">
                            <i class="fas fa-user-shield"></i>
                            <h5>Admin</h5>
                            <p class="mb-0 small">Join as admin</p>
                        </div>
                    </div>

                    <form id="registrationForm" action="registeruser.php" method="POST">
                        <input type="hidden" id="regUserType" name="userType" required>
                        
                        <!-- Common Fields -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">First Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="firstName" name="firstName" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">Last Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="lastName" name="lastName" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="regEmail" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="regEmail" name="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="regPassword" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="regPassword" name="password" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirmPassword" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                                </div>
                            </div>
                        </div>

                        <!-- Role-specific fields will be dynamically shown/hidden -->
                        <div id="studentFields" style="display: none;">
                            <!-- Student fields removed as requested -->
                        </div>

                        <div id="teacherFields" style="display: none;">
                            <!-- Teacher fields removed as requested -->
                        </div>

                        <div id="adminFields" style="display: none;">
                            <!-- Admin fields removed as requested -->
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-user-plus me-2"></i>
                                Register Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="assets/js/registration.js"></script> -->
    <script>
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePassword');

            togglePasswordBtn.addEventListener('click', () => {
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;

                const icon = togglePasswordBtn.querySelector('i');
                icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
            });

            // Wait for the DOM to be loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Get all the necessary elements
            const userTypeCards = document.querySelectorAll('.user-type-card');
            const userTypeInput = document.getElementById('regUserType');
            const form = document.getElementById('registrationForm');
            const studentFields = document.getElementById('studentFields');
            const teacherFields = document.getElementById('teacherFields');
            const adminFields = document.getElementById('adminFields');

            // Handle card selection
            userTypeCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Remove active class from all cards
                    userTypeCards.forEach(c => c.classList.remove('active'));
                    
                    // Add active class to clicked card
                    this.classList.add('active');
                    
                    // Get the value directly from data-value attribute
                    const value = this.getAttribute('data-value');
                    userTypeInput.value = value;
                    
                    // Hide all specific fields
                    studentFields.style.display = 'none';
                    teacherFields.style.display = 'none';
                    adminFields.style.display = 'none';
                    
                    // Show the appropriate fields
                    if (value === '3') {
                        studentFields.style.display = 'block';
                    } else if (value === '2') {
                        teacherFields.style.display = 'block';
                    } else if (value === '1') {
                        adminFields.style.display = 'block';
                    }
                });
            });

            // Form validation
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Prevent normal form submission

                if (!userTypeInput.value) {
                    alert('Please select a user type');
                    return;
                }

                const password = document.getElementById('regPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;

                if (password !== confirmPassword) {
                    alert('Passwords do not match');
                    return;
                }

                // Submit form using fetch
                fetch('registeruser.php', {
                    method: 'POST',
                    body: new FormData(form)
                })
                .then(response => response.text())
                .then(data => {
                    if (data.trim() === 'exists') {
                        // Show error in the registration modal
                        const alertDiv = document.getElementById('registrationAlerts');
                        alertDiv.innerHTML = `
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                Email is already registered
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>`;
                    } else {
                        // Registration successful
                        window.location.reload(); // Only reload on success
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred during registration');
                });
            });
        });
    </script>
    <style>
        .user-type-cards {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .user-type-card {
            flex: 1;
            text-align: center;
            padding: 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
            border: 2px solid transparent;
        }
        .user-type-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .user-type-card.active {
            background: #e7f1ff;
            border-color: #0d6efd;
            color: #0d6efd;
        }
        .user-type-card i {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        /* Form validation styles */
        .was-validated .form-control:invalid:focus,
        .was-validated .form-select:invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
        }
        
        .was-validated .form-control:valid:focus,
        .was-validated .form-select:valid:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }
        
        /* Loading spinner animation */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .fa-spin {
            animation: spin 1s linear infinite;
        }
    </style>
</body>
</body>
</html> 