<?php
session_start();
include("connection.php");

// Only process POST requests
if($_SERVER['REQUEST_METHOD'] != 'POST') {
    exit();
}

// ============================================
// STEP 1: GET FORM DATA
// ============================================
$studentId = intval($_POST['student_id'] ?? 0);
$firstName = trim($_POST['firstName'] ?? '');
$lastName = trim($_POST['lastName'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$address = trim($_POST['address'] ?? '');
$dateOfBirth = trim($_POST['date_of_birth'] ?? '');

// Check if student ID is valid
if($studentId == 0) {
    echo "error:Invalid student ID";
    exit();
}

// ============================================
// STEP 2: VALIDATE ALL FIELDS
// ============================================
$errors = [];

// Validate First Name
if(empty($firstName)) {
    $errors[] = "First name is required";
} elseif(strlen($firstName) < 2) {
    $errors[] = "First name must be at least 2 characters";
} elseif(strlen($firstName) > 50) {
    $errors[] = "First name must not exceed 50 characters";
} elseif(!preg_match("/^[a-zA-Z\s'-]+$/", $firstName)) {
    $errors[] = "First name can only contain letters, spaces, hyphens, and apostrophes";
}

// Validate Last Name
if(empty($lastName)) {
    $errors[] = "Last name is required";
} elseif(strlen($lastName) < 2) {
    $errors[] = "Last name must be at least 2 characters";
} elseif(strlen($lastName) > 50) {
    $errors[] = "Last name must not exceed 50 characters";
} elseif(!preg_match("/^[a-zA-Z\s'-]+$/", $lastName)) {
    $errors[] = "Last name can only contain letters, spaces, hyphens, and apostrophes";
}

// Validate Email
if(empty($email)) {
    $errors[] = "Email is required";
} elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
} elseif(strlen($email) > 100) {
    $errors[] = "Email must not exceed 100 characters";
}

// Validate Phone
if(empty($phone)) {
    $errors[] = "Phone number is required";
} elseif(!preg_match("/^[0-9\s\+\-\(\)]+$/", $phone)) {
    $errors[] = "Phone number can only contain numbers, spaces, +, -, and ()";
} elseif(strlen($phone) < 10) {
    $errors[] = "Phone number must be at least 10 digits";
} elseif(strlen($phone) > 20) {
    $errors[] = "Phone number must not exceed 20 characters";
}

// Validate Gender
if(empty($gender)) {
    $errors[] = "Gender is required";
} elseif(!in_array($gender, ['Male', 'Female', 'Other'])) {
    $errors[] = "Invalid gender selection";
}

// Validate Address
if(empty($address)) {
    $errors[] = "Address is required";
} elseif(strlen($address) < 10) {
    $errors[] = "Address must be at least 10 characters";
} elseif(strlen($address) > 500) {
    $errors[] = "Address must not exceed 500 characters";
}

// Validate Date of Birth
if(empty($dateOfBirth)) {
    $errors[] = "Date of birth is required";
} else {
    $dobTimestamp = strtotime($dateOfBirth);
    if($dobTimestamp === false) {
        $errors[] = "Invalid date of birth format";
    } else {
        $dobDate = date('Y-m-d', $dobTimestamp);
        $today = date('Y-m-d');
        
        // Check if date is in future
        if($dobDate > $today) {
            $errors[] = "Date of birth cannot be in the future";
        }
        
        // Check if student is at least 18 years old
        $age = date_diff(date_create($dateOfBirth), date_create('today'))->y;
        if($age < 18) {
            $errors[] = "Student must be at least 18 years old";
        }
    }
}

// Validate Image (optional)
$imagePath = null;
if(isset($_FILES['image']) && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['image'];
    
    // Check upload errors
    if($file['error'] != UPLOAD_ERR_OK) {
        if($file['error'] == UPLOAD_ERR_INI_SIZE || $file['error'] == UPLOAD_ERR_FORM_SIZE) {
            $errors[] = "Image file is too large (maximum 2MB allowed)";
        } else {
            $errors[] = "Error uploading image file";
        }
    } else {
        // Check file size (2MB max)
        $maxSize = 2 * 1024 * 1024; // 2MB in bytes
        if($file['size'] > $maxSize) {
            $errors[] = "Image file size must not exceed 2MB";
        }
        
        // Check file type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($file['tmp_name']);
        if(!in_array($fileType, $allowedTypes)) {
            $errors[] = "Invalid image type. Only JPEG, PNG, and GIF are allowed";
        }
        
        // Check file extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if(!in_array($extension, $allowedExtensions)) {
            $errors[] = "Invalid image extension. Only .jpg, .jpeg, .png, and .gif are allowed";
        }
    }
}

// ============================================
// STEP 3: IF ERRORS FOUND, RETURN THEM
// ============================================
if(!empty($errors)) {
    echo "error:" . implode(" | ", $errors);
    exit();
}

// ============================================
// STEP 4: SECURE THE DATA (PREVENT SQL INJECTION)
// ============================================
$firstName = mysqli_real_escape_string($conn, $firstName);
$lastName = mysqli_real_escape_string($conn, $lastName);
$email = mysqli_real_escape_string($conn, $email);
$phone = mysqli_real_escape_string($conn, $phone);
$gender = mysqli_real_escape_string($conn, $gender);
$address = mysqli_real_escape_string($conn, $address);
$dateOfBirth = mysqli_real_escape_string($conn, $dateOfBirth);

// ============================================
// STEP 5: UPLOAD IMAGE (IF PROVIDED)
// ============================================
if(isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
    $file = $_FILES['image'];
    $uploadFolder = __DIR__ . '/assets/uploads/';
    
    // Create upload folder if it doesn't exist
    if(!is_dir($uploadFolder)) {
        mkdir($uploadFolder, 0777, true);
    }
    
    // Generate unique filename
    $originalName = basename($file['name']);
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
    $newFileName = $safeName . '_' . time() . '.' . $extension;
    $destination = $uploadFolder . $newFileName;
    
    // Move uploaded file
    if(move_uploaded_file($file['tmp_name'], $destination)) {
        $imagePath = 'assets/uploads/' . $newFileName;
    } else {
        echo "error:Failed to upload image file";
        exit();
    }
}

// ============================================
// STEP 6: CHECK IF EMAIL ALREADY EXISTS (FOR OTHER STUDENTS)
// ============================================
$checkEmail = "SELECT id FROM student_details WHERE email = '$email' AND id != $studentId";
$result = mysqli_query($conn, $checkEmail);

if($result && mysqli_num_rows($result) > 0) {
    echo "exists";
    exit();
}

// ============================================
// STEP 7: UPDATE STUDENT IN DATABASE
// ============================================
// Build UPDATE query
$updateFields = "first_name = '$firstName', 
                 last_name = '$lastName', 
                 email = '$email', 
                 phone = '$phone', 
                 gender = '$gender', 
                 address = '$address', 
                 date_of_birth = '$dateOfBirth'";

// Add image path if new image was uploaded
if($imagePath != null) {
    $updateFields .= ", image_path = '" . mysqli_real_escape_string($conn, $imagePath) . "'";
}

// Execute update query
$updateQuery = "UPDATE student_details SET $updateFields WHERE id = $studentId";

if(mysqli_query($conn, $updateQuery)) {
    echo "success";
} else {
    echo "error:" . mysqli_error($conn);
}

?>

