<?php 

error_reporting(0);

// Database connection
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "student_mangment_system";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if($conn)
{
    //echo "Connected successfully";
}

else
{
    echo "failed to connect";
}

?>