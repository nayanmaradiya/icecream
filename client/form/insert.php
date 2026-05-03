    <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);



$con = mysqli_connect('localhost','root','','brothers_icecream');
if(!$con){
    die("connection failed" .mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $Name = $_POST['user_name'];
    $Email = $_POST['email'];
    $Number = $_POST['number'];
    $Password = $_POST['password'];


    
    $sql="INSERT INTO user( user_name, Email, Number,Password) 
        VALUES ('$Name', '$Email', '$Number', '$Password')";

            if(mysqli_query($con,$sql))
            {
              echo"<script>  alert('Registration successful');
                window.location.href = 'login.php'; </script>";
            }
            else{
                echo "query error" .mysqli_error($con);
            }
        }
            else
                {
                echo "submit not";
            }
        

?>
