<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .registration-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #6AB1E7 0%, #4B7BE5 100%);
        }
        .logo-section {
            margin-bottom: 2rem;
        }
        .logo-icon {
            font-size: 3rem;
            color: #4B7BE5;
            margin-bottom: 1rem;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        .card-body {
            padding: 2.5rem;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 3px rgba(75, 123, 229, 0.2);
            border-color: #4B7BE5;
        }
        .btn-primary {
            background: #4B7BE5;
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #3667D6;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(75, 123, 229, 0.3);
        }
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
        }
        .user-type-card.active {
            background: #4B7BE5;
            color: white;
        }
        .user-type-card i {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .floating-shapes {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
            pointer-events: none;
        }
        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }
        @keyframes float {
            0% { transform: translate(0, 0); }
            50% { transform: translate(100px, 100px); }
            100% { transform: translate(0, 0); }
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape" style="width: 100px; height: 100px; top: 10%; left: 10%;"></div>
        <div class="shape" style="width: 150px; height: 150px; top: 20%; right: 20%;"></div>
        <div class="shape" style="width: 80px; height: 80px; bottom: 30%; left: 30%;"></div>
    </div>
    
    <div class="registration-page py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card animate__animated animate__fadeIn">
                        <div class="card-body">
                            <div class="text-center logo-section">
                                <div class="logo-icon animate__animated animate__bounceIn">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <h2 class="mb-2">Create an Account</h2>
                                <p class="text-muted">Join our learning community today</p>
                            </div>

                        <!-- Alert Container -->
                        <div id="alertContainer"></div>

                        <!-- Registration Form -->
                        <form id="registrationForm" action="registeruser.php" method="POST">
                            <!-- User Type Selection -->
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
                            <input type="hidden" id="userType" name="userType" required>

                            <!-- Common Fields -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="firstName" name="firstName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" name="lastName" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                                </div>
                            </div>

                            <!-- Student Specific Fields -->
                            <div id="studentSpecificFields" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="studentId" class="form-label">Student ID</label>
                                        <input type="text" class="form-control" id="studentId" name="studentId">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="department" class="form-label">Department</label>
                                        <select class="form-select" id="department" name="department">
                                            <option value="">Select Department</option>
                                            <option value="cs">Computer Science</option>
                                            <option value="engineering">Engineering</option>
                                            <option value="business">Business</option>
                                            <option value="arts">Arts</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="year" class="form-label">Year</label>
                                    <select class="form-select" id="year" name="year">
                                        <option value="">Select Year</option>
                                        <option value="1">First Year</option>
                                        <option value="2">Second Year</option>
                                        <option value="3">Third Year</option>
                                        <option value="4">Fourth Year</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Teacher Specific Fields -->
                            <div id="teacherSpecificFields" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="teacherId" class="form-label">Teacher ID</label>
                                        <input type="text" class="form-control" id="teacherId" name="teacherId">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="subject" class="form-label">Subject</label>
                                        <input type="text" class="form-control" id="subject" name="subject">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="qualification" class="form-label">Qualification</label>
                                    <select class="form-select" id="qualification" name="qualification">
                                        <option value="">Select Qualification</option>
                                        <option value="bachelors">Bachelor's Degree</option>
                                        <option value="masters">Master's Degree</option>
                                        <option value="phd">Ph.D</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Admin Specific Fields -->
                            <div id="adminSpecificFields" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="adminId" class="form-label">Admin ID</label>
                                        <input type="text" class="form-control" id="adminId" name="adminId">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <select class="form-select" id="role" name="role">
                                            <option value="">Select Role</option>
                                            <option value="system_admin">System Administrator</option>
                                            <option value="academic_admin">Academic Administrator</option>
                                            <option value="support_admin">Support Administrator</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button class="btn btn-primary">Register</button>
                                <a href="index.php" class="btn btn-outline-secondary">Already have an account? Login</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Wait for the DOM to be loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Get all the necessary elements
            const userTypeCards = document.querySelectorAll('.user-type-card');
            const userTypeInput = document.getElementById('userType');
            const form = document.getElementById('registrationForm');
            const studentFields = document.getElementById('studentSpecificFields');
            const teacherFields = document.getElementById('teacherSpecificFields');
            const adminFields = document.getElementById('adminSpecificFields');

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
                if (!userTypeInput.value) {
                    e.preventDefault();
                    alert('Please select a user type');
                    return;
                }

                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('confirmPassword').value;

                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match');
                    return;
                }
            });
        });
    </script>
</body>
</html>
