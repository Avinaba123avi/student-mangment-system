<?php

session_start();
// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
} elseif ($_SESSION['user_type'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include("connection.php");

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- <link href="../assets/css/style.css" rel="stylesheet"> -->
     <style>
        /* Custom CSS for Student Management System */

:root {
    --primary-color: #0d6efd;
    --secondary-color: #6c757d;
    --success-color: #198754;
    --danger-color: #dc3545;
    --warning-color: #ffc107;
    --info-color: #0dcaf0;
    --light-color: #f8f9fa;
    --dark-color: #212529;
}

/* General Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
}

.max-w-md {
    max-width: 400px;
}

/* Login Page Styles */
.overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.9), rgba(13, 110, 253, 0.7));
}

.card {
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), #0056b3);
    border: none;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
}

/* Dashboard Styles */
.sidebar {
    min-height: 100vh;
    background: linear-gradient(180deg, var(--primary-color), #0056b3);
    color: white;
}

.sidebar .nav-link {
    color: rgba(255, 255, 255, 0.8);
    border-radius: 8px;
    margin: 2px 0;
    transition: all 0.3s ease;
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    color: white;
    background-color: rgba(255, 255, 255, 0.1);
    transform: translateX(5px);
}

.sidebar .nav-link i {
    width: 20px;
    margin-right: 10px;
}

.main-content {
    background-color: #f8f9fa;
    min-height: 100vh;
}

.top-navbar {
    background: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    border-radius: 0 0 15px 15px;
}

/* Card Styles */
.dashboard-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: none;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
}

/* Table Styles */
.table {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
}

.table thead th {
    background: linear-gradient(135deg, var(--primary-color), #0056b3);
    color: white;
    border: none;
    font-weight: 600;
}

/* Form Styles */
.form-control {
    border-radius: 8px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.form-control.is-invalid {
    border-color: var(--danger-color);
}

.form-control.is-invalid:focus {
    border-color: var(--danger-color);
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.error-message {
    font-size: 0.875rem;
    margin-top: 0.25rem;
    display: none;
}

input[name="gender"].is-invalid {
    border-color: var(--danger-color);
}

input[name="gender"].is-invalid ~ label {
    color: var(--danger-color);
}

.form-check-input.is-invalid {
    border-color: var(--danger-color);
}

.form-check-input.is-invalid:checked {
    background-color: var(--danger-color);
    border-color: var(--danger-color);
}

/* Button Styles */
.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

/* Badge Styles */
.badge {
    border-radius: 20px;
    padding: 8px 12px;
    font-weight: 500;
}

/* Alert Styles */
.alert {
    border-radius: 10px;
    border: none;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

/* Modal Styles */
.modal-content {
    border-radius: 15px;
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.modal-header {
    border-bottom: 1px solid #e9ecef;
    border-radius: 15px 15px 0 0;
}

/* Progress Bar */
.progress {
    border-radius: 10px;
    height: 8px;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #0056b3;
}

/* Responsive Design */
@media (max-width: 768px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: -100%;
        z-index: 1000;
        transition: left 0.3s ease;
    }
    
    .sidebar.show {
        left: 0;
    }
    
    .main-content {
        margin-left: 0;
    }
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.slide-in {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        transform: translateX(-100%);
    }
    to {
        transform: translateX(0);
    }
}

/* Loading Spinner */
.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid var(--primary-color);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Status Indicators */
.status-online {
    color: var(--success-color);
}

.status-offline {
    color: var(--danger-color);
}

.status-pending {
    color: var(--warning-color);
}

/* Custom Utilities */
.text-gradient {
    background: linear-gradient(135deg, var(--primary-color), #0056b3);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, var(--primary-color), #0056b3);
}

.bg-gradient-success {
    background: linear-gradient(135deg, var(--success-color), #146c43);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, var(--warning-color), #e0a800);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, var(--danger-color), #b02a37);
} 
     </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <i class="fas fa-user-shield fa-3x text-white mb-3"></i>
                        <h5 class="text-white">Admin Portal</h5>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#dashboard" data-section="dashboard">
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="action_student.php" data-section="students">
                                <i class="fas fa-user-graduate"></i>
                                Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#teachers" data-section="teachers">
                                <i class="fas fa-chalkboard-teacher"></i>
                                Teachers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#courses" data-section="courses">
                                <i class="fas fa-book"></i>
                                Courses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#classes" data-section="classes">
                                <i class="fas fa-users"></i>
                                Classes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#reports" data-section="reports">
                                <i class="fas fa-chart-bar"></i>
                                Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#settings" data-section="settings">
                                <i class="fas fa-cog"></i>
                                Settings
                            </a>
                        </li>
                    </ul>
                    
                    <hr class="text-white">
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php" id="logoutBtn">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <!-- Top Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light top-navbar mb-4">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target=".sidebar">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        
                        <div class="d-flex align-items-center">
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                    <img src="https://via.placeholder.com/32x32" class="rounded-circle me-2" alt="Profile">
                                    <span id="adminName"><?php echo $_SESSION['name']; ?></span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                                    <li><a class="dropdown-item" href="#settings"><i class="fas fa-cog me-2"></i>Settings</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="logout.php" id="logoutBtn2"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Dashboard Section -->
                <div id="dashboard" class="content-section active">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Admin Dashboard</h1>
                        <div class="btn-toolbar mb-2 mb-md-0">
                            <div class="btn-group me-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary">Print</button>
                            </div>
                        </div>
                    </div>

               <!-- Students Section -->
<div id="students" class="content-section">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Students Management</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-primary" id="addStudentBtn">
                <i class="fas fa-plus"></i> Add New Student
            </button>
        </div>
    </div>
    
    <!-- Success Message Alert -->
    <?php if(isset($_GET['success'])): ?>
        <?php if($_GET['success'] == 'updated'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Success!</strong> Student updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif($_GET['success'] == 'deleted'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Success!</strong> Student deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    
    <!-- Error Message Alert -->
    <?php if(isset($_GET['error'])): ?>
        <?php 
        $errorMessages = [
            'invalid_id' => 'Invalid student ID.',
            'not_found' => 'Student not found.',
            'delete_failed' => 'Failed to delete student. Please try again.'
        ];
        $errorMsg = $errorMessages[$_GET['error']] ?? 'An error occurred.';
        ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Error!</strong> <?php echo htmlspecialchars($errorMsg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 10%;">First Name</th>
                    <th style="width: 10%;">Last Name</th>
                    <th style="width: 20%;">Email</th>
                    <th style="width: 10%;">Phone</th>
                    <th style="width: 10%;">Gender</th>
                    <th style="width: 15%;">Address</th>
                    <th style="width: 10%;">Date of Birth</th>
                    <th style="width: 10%;">Image</th>
                    <th style="width: 10%;">Actions</th>
                </tr>
            </thead>
            <tbody id="studentsTableBody">
                <?php
                $records_per_page = 3;

                // Get current page from URL (default = 1)
                $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
    
                // Calculate offset
                $offset = ($page - 1) * $records_per_page;
    
                // Count total records
                $count_sql = "SELECT COUNT(*) AS total FROM student_details";
                $count_result = mysqli_query($conn, $count_sql);
                $count_row = mysqli_fetch_assoc($count_result);
                $total_records = $count_row['total'];
                $total_pages = ceil($total_records / $records_per_page);
    
                $sql = "SELECT id, first_name, last_name, email, phone, gender, address, date_of_birth, image_path 
                FROM student_details 
                ORDER BY id ASC 
                LIMIT $records_per_page OFFSET $offset";
                    $students_rs = mysqli_query($conn, $sql);
                if ($students_rs && mysqli_num_rows($students_rs) > 0) {
                    $rowNum = $offset + 1;
                    while ($stu = mysqli_fetch_assoc($students_rs)) {
                        $img = '';
                        if (!empty($stu['image_path'])) {
                            $safeImg = htmlspecialchars($stu['image_path']);
                            $img = '<img src="' . $safeImg . '" alt="Image" style="width:100px;height:100px;object-fit:cover;border-radius:4px;">';
                        }
                        echo '<tr>';
                        echo '<td>' . $rowNum++ . '</td>';
                        echo '<td>' . htmlspecialchars($stu['first_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($stu['last_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($stu['email']) . '</td>';
                        echo '<td>' . htmlspecialchars($stu['phone']) . '</td>';
                        echo '<td>' . htmlspecialchars($stu['gender']) . '</td>';
                        echo '<td>' . htmlspecialchars($stu['address']) . '</td>';
                        echo '<td>' . htmlspecialchars($stu['date_of_birth']) . '</td>';
                        echo '<td>' . $img . '</td>';
                        echo '<td>';
                        echo '<a href="edit_student.php?id=' . $stu['id'] . '" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i> Edit</a>';
                        echo '<a href="delete_student.php?id=' . $stu['id'] . '" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</a>';
                        //echo '<button class="btn btn-sm btn-danger" onclick="deleteStudent(' . $stu['id'] . ', \'' . htmlspecialchars($stu['first_name'] . ' ' . $stu['last_name'], ENT_QUOTES) . '\')"><i class="fas fa-trash"></i> Delete</button>';
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="10" class="text-center text-muted">No students found</td></tr>';
                }
                ?>
            </tbody>
        </table>
        <!-- Pagination -->   <!-- Pagination Section -->
    <?php if ($total_pages > 1): ?>
    <nav aria-label="Student pagination">
        <ul class="pagination justify-content-center">

            <!-- Previous -->
            <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                <a class="page-link" href="?page=<?php echo max(1, $page - 1); ?>">Previous</a>
            </li>

            <!-- Page Numbers -->
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php if ($page == $i) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <!-- Next -->
            <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                <a class="page-link" href="?page=<?php echo min($total_pages, $page + 1); ?>">Next</a>
            </li>

        </ul>
    </nav>
    <?php endif; ?>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addStudentForm" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="studentFirstName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="studentFirstName" name="firstName" required>
                                <div class="error-message text-danger small mt-1" id="error_firstName"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="studentLastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="studentLastName" name="lastName" required>
                                <div class="error-message text-danger small mt-1" id="error_lastName"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="studentEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="studentEmail" name="email" required>
                                <div class="error-message text-danger small mt-1" id="error_email"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="studentPhone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="studentPhone" name="phone" required>
                                <div class="error-message text-danger small mt-1" id="error_phone"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Gender</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="genderMale" value="Male" required>
                            <label class="form-check-label" for="genderMale">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female" required>
                            <label class="form-check-label" for="genderFemale">Female</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="genderOther" value="Other" required>
                            <label class="form-check-label" for="genderOther">Other</label>
                        </div>
                        <div class="error-message text-danger small mt-1" id="error_gender"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="studentDob" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="studentDob" name="date_of_birth" required>
                                <div class="error-message text-danger small mt-1" id="error_date_of_birth"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="studentImage" class="form-label">Image Upload</label>
                                <input type="file" class="form-control" id="studentImage" name="image" accept="image/*">
                                <div class="error-message text-danger small mt-1" id="error_image"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="studentAddress" class="form-label">Address</label>
                        <textarea class="form-control" id="studentAddress" name="address" rows="2" required></textarea>
                        <div class="error-message text-danger small mt-1" id="error_address"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveStudentBtn">Add Student</button>
            </div>
        </div>
    </div>
</div>

<!-- jQuery (for AJAX) and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Function to clear all error messages
function clearAllErrors() {
    $('.error-message').text('').hide();
    $('.form-control').removeClass('is-invalid');
    $('input[name="gender"]').removeClass('is-invalid');
    $('input[name="gender"]').closest('.form-check').find('label').css('color', '');
}

// Function to show error under a specific field
function showFieldError(fieldName, message) {
    const errorId = 'error_' + fieldName;
    $('#' + errorId).text(message).show();
    const inputId = fieldName === 'firstName' ? 'studentFirstName' :
                    fieldName === 'lastName' ? 'studentLastName' :
                    fieldName === 'email' ? 'studentEmail' :
                    fieldName === 'phone' ? 'studentPhone' :
                    fieldName === 'date_of_birth' ? 'studentDob' :
                    fieldName === 'address' ? 'studentAddress' :
                    fieldName === 'image' ? 'studentImage' : '';
    
    if (inputId) {
        $('#' + inputId).addClass('is-invalid');
    } else if (fieldName === 'gender') {
        $('input[name="gender"]').addClass('is-invalid');
        $('input[name="gender"]').closest('.form-check').find('label').css('color', '#dc3545');
    }
}

// Function to parse PHP errors and display under fields
function displayServerErrors(errorResponse) {
    clearAllErrors();
    
    // Parse error messages (format: "error:message1 | message2")
    if (errorResponse.startsWith('error:')) {
        const errors = errorResponse.substring(6).split(' | ');
        
        errors.forEach(function(errorMsg) {
            errorMsg = errorMsg.trim();
            
            // Map error messages to field names
            const errorLower = errorMsg.toLowerCase();
            
            if (errorLower.includes('first name')) {
                showFieldError('firstName', errorMsg);
            } else if (errorLower.includes('last name')) {
                showFieldError('lastName', errorMsg);
            } else if (errorLower.includes('email')) {
                showFieldError('email', errorMsg);
            } else if (errorLower.includes('phone')) {
                showFieldError('phone', errorMsg);
            } else if (errorLower.includes('gender')) {
                showFieldError('gender', errorMsg);
            } else if (errorLower.includes('date of birth') || 
                      errorLower.includes('dob') || 
                      errorLower.includes('student must be') || 
                      errorLower.includes('years old') ||
                      errorLower.includes('cannot be in the future') ||
                      errorLower.includes('age') ||
                      errorLower.includes('date')) {
                showFieldError('date_of_birth', errorMsg);
            } else if (errorLower.includes('address')) {
                showFieldError('address', errorMsg);
            } else if (errorLower.includes('image')) {
                showFieldError('image', errorMsg);
            } else {
                // Show in a general error area or first field
                showFieldError('firstName', errorMsg);
            }
        });
    }
}

// Remove error on input change
$(document).on('input change', '.form-control, input[name="gender"]', function() {
    $(this).removeClass('is-invalid');
    const fieldName = $(this).attr('name') || $(this).attr('id');
    if (fieldName === 'firstName') {
        $('#error_firstName').hide();
    } else if (fieldName === 'lastName') {
        $('#error_lastName').hide();
    } else if (fieldName === 'email') {
        $('#error_email').hide();
    } else if (fieldName === 'phone') {
        $('#error_phone').hide();
    } else if (fieldName === 'gender') {
        $('#error_gender').hide();
        $('input[name="gender"]').removeClass('is-invalid');
    } else if (fieldName === 'date_of_birth') {
        $('#error_date_of_birth').hide();
    } else if (fieldName === 'address') {
        $('#error_address').hide();
    } else if (fieldName === 'image') {
        $('#error_image').hide();
    }
});

// Use jQuery AJAX to submit the form to addstudent.php
$(document).ready(function() {
    $('#addStudentBtn').on('click', function() {
        clearAllErrors();
        const modal = new bootstrap.Modal(document.getElementById('addStudentModal'));
        modal.show();
    });

    $('#saveStudentBtn').on('click', function() {
        clearAllErrors();
        
        // Client-side validation
        let hasErrors = false;
        
        const firstName = $('#studentFirstName').val().trim();
        const lastName = $('#studentLastName').val().trim();
        const email = $('#studentEmail').val().trim();
        const phone = $('#studentPhone').val().trim();
        const gender = $('input[name="gender"]:checked').length;
        const dob = $('#studentDob').val();
        const address = $('#studentAddress').val().trim();

        if (!firstName) {
            showFieldError('firstName', 'First name is required');
            hasErrors = true;
        }
        if (!lastName) {
            showFieldError('lastName', 'Last name is required');
            hasErrors = true;
        }
        if (!email) {
            showFieldError('email', 'Email is required');
            hasErrors = true;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showFieldError('email', 'Invalid email format');
            hasErrors = true;
        }
        if (!phone) {
            showFieldError('phone', 'Phone number is required');
            hasErrors = true;
        }
        if (!gender) {
            showFieldError('gender', 'Gender is required');
            hasErrors = true;
        }
        if (!dob) {
            showFieldError('date_of_birth', 'Date of birth is required');
            hasErrors = true;
        }
        if (!address) {
            showFieldError('address', 'Address is required');
            hasErrors = true;
        }

        if (hasErrors) {
            return;
        }

        const form = document.getElementById('addStudentForm');
        const formData = new FormData(form);

        $.ajax({
            url: 'addstudent.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(resp) {
                if (resp === 'exists') {
                    showFieldError('email', 'Email already exists');
                    return;
                }
                if (resp === 'success') {
                    alert('Student added successfully!');
                    const modalEl = document.getElementById('addStudentModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    clearAllErrors();
                    
                    // Reload page to show new student from database
                    location.reload();
                    return;
                }

                // Display server-side validation errors
                displayServerErrors(resp);
            },
            error: function() {
                alert('Network error. Please try again.');
            }
        });
    });
});

// Add confirmation dialog to delete links (using event delegation)
document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        const deleteLink = e.target.closest('a[href*="delete_student.php"]');
        if(deleteLink) {
            const row = deleteLink.closest('tr');
            const firstName = row.querySelector('td:nth-child(2)')?.textContent?.trim() || '';
            const lastName = row.querySelector('td:nth-child(3)')?.textContent?.trim() || '';
            const studentName = (firstName + ' ' + lastName).trim();
            
            if(!confirm('Are you sure you want to delete student: ' + studentName + '?\n\nThis action cannot be undone.')) {
                e.preventDefault();
            }
        }
    });
});

function addStudentToTable(student) {
    const tbody = document.getElementById('studentsTableBody');
    const newRow = document.createElement('tr');
    const newId = tbody.children.length + 1;

    const imgCell = student.imageName
        ? `<img src="assets/uploads/${student.imageName}" alt="Image" style="width:100px;height:100px;object-fit:cover;border-radius:4px;">`
        : '';

    // Note: This function is not used anymore since page reloads after adding
    // But kept for reference - student.id would need to come from server response
    newRow.innerHTML = `
        <td>${newId}</td>
        <td>${student.firstName}</td>
        <td>${student.lastName}</td>
        <td>${student.email}</td>
        <td>${student.phone}</td>
        <td>${student.gender}</td>
        <td>${student.address}</td>
        <td>${student.dob}</td>
        <td>${imgCell}</td>
        <td>
            <a href="edit_student.php?id=${student.id || ''}" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i> Edit</a>
            <a href="delete_student.php?id=${student.id || ''}" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</a>
           
        </td>
    `;

    tbody.appendChild(newRow);
}
</script>
</body>
</html> 