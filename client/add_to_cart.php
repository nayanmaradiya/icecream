<?php
session_start();
include("../client/dbconnect.php");

if (!isset($_SESSION['name'])) {
    echo "<script>
        alert('Please login first!');
        window.location.href='form/login.php';
    </script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['id'];
    $quantity = $_POST['quantity'];
    $user_name = $_SESSION['name'];

    // Product details from DB
    $query = "SELECT * FROM icecream WHERE id = '$product_id'";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        $product_name = $product['product_name'];
        $product_category = $product['product_category'];
        $product_price = $product['product_price'];
        $product_image = $product['product_image'];
        $product_quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;


        // Check if already exists for this user
        $check = mysqli_query($conn, "SELECT * FROM cart WHERE product_id='$product_id' AND user_name='$user_name'");
        if (mysqli_num_rows($check) > 0) {
            // Agar already cart me hai, to sirf alert dikhao
            echo "<script>
                alert('Already Added to Cart!');
                window.history.back();
            </script>";
        } else {
            mysqli_query($conn, "INSERT INTO cart (product_id, user_name, product_name, product_category, product_price, product_image, product_quantity)
VALUES ('$product_id','$user_name','$product_name', '$product_category', '$product_price', '$product_image', '$product_quantity')");
            echo "<script>
                alert('Item Added to Cart!');
                window.history.back();
            </script>";
        }
       
    }
}
?>
