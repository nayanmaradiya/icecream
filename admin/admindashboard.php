<?php
session_start();
$conn = new mysqli("localhost", "root", "", "brothers_icecream");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Database me admin check 
    $query = "SELECT * FROM admin WHERE admin_name='$username' AND admin_password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Username or Password'); window.location='admin.php';</script>";
    }
}
?>