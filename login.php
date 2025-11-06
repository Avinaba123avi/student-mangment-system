<?php 
session_start();

// Database connection
include 'connection.php';

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $user_type = mysqli_real_escape_string($conn, $_POST['userType']);

    $sql = "SELECT * FROM users WHERE email='{$email}' AND password='{$password}' AND type_id ='{$user_type}'";
    $data = mysqli_query($conn, $sql);
    
    if (!$data) {
        die("Query failed: " . mysqli_error($conn));
    }
    
    $row = mysqli_fetch_assoc($data);
    

    
    if ($row) {
        if($row['type_id'] == 1)
        {
            $_SESSION['username'] = $row['type_id'];
            $_SESSION['name'] = $row['first_name'];
            $_SESSION['user_type'] = "admin";
            header("Location:admin.php");
            exit();
        }
        else if($row['type_id'] == 2)
        {
           
            $_SESSION['username'] = $row['type_id'];
            $_SESSION['name'] = $row['first_name'];
             $_SESSION['user_type'] = "teacher";
            header("Location: teacher.php");
            exit();
        }   
        else if($row['type_id'] == 3)
        {
             $_SESSION['username'] = $row['type_id'];
             $_SESSION['name'] = $row['first_name'];
              $_SESSION['user_type'] = "student";
            header("Location: student.php");
            exit();
        }
        else
        {
            $message = "Invalid email or password";
            $_SESSION['message'] = $message;
            header("Location: index.php");
        }
    } else {
         $message = "Invalid email or password";
         $_SESSION['message'] = $message;
         header("Location: index.php");
}
}

?>