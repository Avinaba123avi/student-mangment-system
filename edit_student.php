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

// Handle form submission
$successMessage = '';
$errorMessages = [];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get student ID from form
    $studentId = intval($_POST['student_id'] ?? 0);
    
    // Get form data
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $dateOfBirth = trim($_POST['date_of_birth'] ?? '');
    
    // Validate all fields (same validation as addstudent.php)
    if(empty($firstName)) {
        $errorMessages[] = "First name is required";
    } elseif(strlen($firstName) < 2) {
        $errorMessages[] = "First name must be at least 2 characters";
    } elseif(strlen($firstName) > 50) {
        $errorMessages[] = "First name must not exceed 50 characters";
    }
    
    if(empty($lastName)) {
        $errorMessages[] = "Last name is required";
    } elseif(strlen($lastName) < 2) {
        $errorMessages[] = "Last name must be at least 2 characters";
    }
    
    if(empty($email)) {
        $errorMessages[] = "Email is required";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessages[] = "Invalid email format";
    }
    
    if(empty($phone)) {
        $errorMessages[] = "Phone number is required";
    } elseif(strlen($phone) < 10) {
        $errorMessages[] = "Phone number must be at least 10 digits";
    }
    
    if(empty($gender)) {
        $errorMessages[] = "Gender is required";
    } elseif(!in_array($gender, ['Male', 'Female', 'Other'])) {
        $errorMessages[] = "Invalid gender selection";
    }
    
    if(empty($address)) {
        $errorMessages[] = "Address is required";
    } elseif(strlen($address) < 10) {
        $errorMessages[] = "Address must be at least 10 characters";
    }
    
    if(empty($dateOfBirth)) {
        $errorMessages[] = "Date of birth is required";
    } else {
        $dobTimestamp = strtotime($dateOfBirth);
        if($dobTimestamp === false) {
            $errorMessages[] = "Invalid date of birth format";
        } else {
            $dobDate = date('Y-m-d', $dobTimestamp);
            $today = date('Y-m-d');
            if($dobDate > $today) {
                $errorMessages[] = "Date of birth cannot be in the future";
            }
            $age = date_diff(date_create($dateOfBirth), date_create('today'))->y;
            if($age < 18) {
                $errorMessages[] = "Student must be at least 18 years old";
            }
        }
    }
    
    // Handle image upload (optional)
    $imagePath = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        if($file['size'] > $maxSize) {
            $errorMessages[] = "Image file size must not exceed 2MB";
        } else {
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $fileType = mime_content_type($file['tmp_name']);
            if(!in_array($fileType, $allowedTypes)) {
                $errorMessages[] = "Invalid image type. Only JPEG, PNG, and GIF are allowed";
            } else {
                $uploadFolder = __DIR__ . '/assets/uploads/';
                if(!is_dir($uploadFolder)) {
                    mkdir($uploadFolder, 0777, true);
                }
                
                $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
                $newFileName = $safeName . '_' . time() . '.' . $extension;
                $destination = $uploadFolder . $newFileName;
                
                if(move_uploaded_file($file['tmp_name'], $destination)) {
                    $imagePath = 'assets/uploads/' . $newFileName;
                }
            }
        }
    }
    
    // If no errors, update the student
    if(empty($errorMessages)) {
        // Escape inputs
        $firstName = mysqli_real_escape_string($conn, $firstName);
        $lastName = mysqli_real_escape_string($conn, $lastName);
        $email = mysqli_real_escape_string($conn, $email);
        $phone = mysqli_real_escape_string($conn, $phone);
        $gender = mysqli_real_escape_string($conn, $gender);
        $address = mysqli_real_escape_string($conn, $address);
        $dateOfBirth = mysqli_real_escape_string($conn, $dateOfBirth);
        
        // Check if email exists for other students
        $checkEmail = "SELECT id FROM student_details WHERE email = '$email' AND id != $studentId";
        $checkResult = mysqli_query($conn, $checkEmail);
        
        if($checkResult && mysqli_num_rows($checkResult) > 0) {
            $errorMessages[] = "Email already exists for another student";
        } else {
            // Build UPDATE query
            $updateFields = "first_name = '$firstName', 
                           last_name = '$lastName', 
                           email = '$email', 
                           phone = '$phone', 
                           gender = '$gender', 
                           address = '$address', 
                           date_of_birth = '$dateOfBirth'";
            
            if($imagePath != null) {
                $updateFields .= ", image_path = '" . mysqli_real_escape_string($conn, $imagePath) . "'";
            }
            
            $updateQuery = "UPDATE student_details SET $updateFields WHERE id = $studentId";
            
            if(mysqli_query($conn, $updateQuery)) {
                // Redirect with success message
                header("Location: action_student.php?success=updated");
                exit();
            } else {
                $errorMessages[] = "Database error: " . mysqli_error($conn);
            }
        }
    }
}

// Get student ID from URL
$studentId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($studentId == 0) {
    header("Location: action_student.php");
    exit();
}

// Fetch student data
$sql = "SELECT * FROM student_details WHERE id = $studentId";
$result = mysqli_query($conn, $sql);

if(!$result || mysqli_num_rows($result) == 0) {
    header("Location: action_student.php");
    exit();
}

$student = mysqli_fetch_assoc($result);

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
        <h1 class="h2">Edit Student Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="action_student.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Students
            </a>
        </div>
    </div>

    <!-- Error Messages -->
    <?php if(!empty($errorMessages)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Error!</strong> Please fix the following errors:
            <ul class="mb-0 mt-2">
                <?php foreach($errorMessages as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Edit Student Form -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="editFirstName" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="editFirstName" name="firstName" value="<?php echo htmlspecialchars(isset($_POST['firstName']) ? $_POST['firstName'] : $student['first_name']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="editLastName" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="editLastName" name="lastName" value="<?php echo htmlspecialchars(isset($_POST['lastName']) ? $_POST['lastName'] : $student['last_name']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="editEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" name="email" value="<?php echo htmlspecialchars(isset($_POST['email']) ? $_POST['email'] : $student['email']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="editPhone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="editPhone" name="phone" value="<?php echo htmlspecialchars(isset($_POST['phone']) ? $_POST['phone'] : $student['phone']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Gender</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="editGenderMale" value="Male" <?php echo ((isset($_POST['gender']) && $_POST['gender'] == 'Male') || (!isset($_POST['gender']) && $student['gender'] == 'Male')) ? 'checked' : ''; ?> required>
                        <label class="form-check-label" for="editGenderMale">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="editGenderFemale" value="Female" <?php echo ((isset($_POST['gender']) && $_POST['gender'] == 'Female') || (!isset($_POST['gender']) && $student['gender'] == 'Female')) ? 'checked' : ''; ?> required>
                        <label class="form-check-label" for="editGenderFemale">Female</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="editGenderOther" value="Other" <?php echo ((isset($_POST['gender']) && $_POST['gender'] == 'Other') || (!isset($_POST['gender']) && $student['gender'] == 'Other')) ? 'checked' : ''; ?> required>
                        <label class="form-check-label" for="editGenderOther">Other</label>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="editDob" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="editDob" name="date_of_birth" value="<?php echo htmlspecialchars(isset($_POST['date_of_birth']) ? $_POST['date_of_birth'] : $student['date_of_birth']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="editImage" class="form-label">Image Upload</label>
                            <input type="file" class="form-control" id="editImage" name="image" accept="image/*">
                            <?php if(!empty($student['image_path'])): ?>
                                <div class="mt-2">
                                    <small class="text-muted">Current Image:</small><br>
                                    <img src="<?php echo htmlspecialchars($student['image_path']); ?>" alt="Current Image" style="width:100px;height:100px;object-fit:cover;border-radius:4px;margin-top:5px;">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="editAddress" class="form-label">Address</label>
                    <textarea class="form-control" id="editAddress" name="address" rows="2" required><?php echo htmlspecialchars(isset($_POST['address']) ? $_POST['address'] : $student['address']); ?></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="action_student.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   
</body>
</html> 