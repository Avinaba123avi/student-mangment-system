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

// Get student ID from URL
$studentId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($studentId == 0) {
    header("Location: action_student.php?error=invalid_id");
    exit();
}

// Fetch student data to get image path before deletion
$sql = "SELECT image_path FROM student_details WHERE id = $studentId";
$result = mysqli_query($conn, $sql);

if(!$result || mysqli_num_rows($result) == 0) {
    header("Location: action_student.php?error=not_found");
    exit();
}

$student = mysqli_fetch_assoc($result);

// Delete the image file if it exists
if(!empty($student['image_path'])) {
    $imagePath = __DIR__ . '/' . $student['image_path'];
    if(file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// Delete the student from database
$deleteQuery = "DELETE FROM student_details WHERE id = $studentId";

if(mysqli_query($conn, $deleteQuery)) {
    header("Location: action_student.php?success=deleted");
    exit();
} else {
    header("Location: action_student.php?error=delete_failed");
    exit();
}

