<?php
session_start();
include("connection.php");

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $fname = $_REQUEST['firstName'];
    $lname = $_REQUEST['lastName'];
    $pass = $_REQUEST['password'];
    $email = $_REQUEST['email'];
    $confpass = $_REQUEST['confirmPassword'];
    $userType = $_REQUEST['userType'];

    // First check if email already exists
    $check_sql = "SELECT * FROM users WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_sql);

    if(mysqli_num_rows($check_result) > 0)
    {
        echo "exists"; // Simple response for JavaScript to handle
        exit();
    }
    else
    {
        // If email doesn't exist, proceed with registration
        $insert_sql = "INSERT INTO users (first_name, last_name, password, confpassword, email, type_id) 
                      VALUES ('$fname', '$lname', '$pass', '$confpass', '$email', '$userType')";
        
        if(mysqli_query($conn, $insert_sql))
        {
            $_SESSION['message'] = "Registration successful! Please login.";
            echo "success";
        }
        else
        {
            echo "error:" . mysqli_error($conn);
        }
        exit();
    }

}

?>