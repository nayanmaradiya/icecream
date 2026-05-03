<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$con = mysqli_connect('localhost','root','','brothers_icecream');
if(!$con){
    die("connection failed: " . mysqli_connect_error());
}

if (isset($_POST['login'])) { 
    $Name = $_POST['user_name'];
    $Password = $_POST['password'];

    $quer = "SELECT * FROM user WHERE user_name ='$Name' AND password ='$Password'";
    $result = mysqli_query($con, $quer);

    if(mysqli_num_rows($result) > 0) {
        $_SESSION['name'] = $Name; 
        echo "<script>
            alert('Successfully Logged In!');
            window.location.href = '../index.php';
        </script>";
    } else {
        echo "<script>
            alert(' Invalid Name or Password');
            window.location.href = 'login.php';
        </script>";
    }
} else {
    echo "Form not submitted!";
}
?>

    