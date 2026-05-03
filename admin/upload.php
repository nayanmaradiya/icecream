<link rel="stylesheet" type="text/css" href="style.css">
<?php
include("adminheader.php");
include("../client/dbconnect.php");

if (isset($_POST['submit'])) {
    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    $detail = $_POST['product_detail'];
    $image = $_POST['product_image'];
    $category = $_POST['product_category'];

    $image = $_FILES['product_image']['name'];
    $tmp_name = $_FILES['product_image']['tmp_name'];
    $upload_dir = "../client/image/";

    if ($image != "") {
        $target_file = $upload_dir . basename($image);
        move_uploaded_file($tmp_name, $target_file);

    
        $sql = "INSERT INTO icecream (`product_name`, `product_price`, `product_image`, `product_category`, `product_detail`) 
                  VALUES ('$name', '$price', '$image', '$category', '$detail')";
        if (mysqli_query($conn, $sql)) {
            header("location: upload.php?success=1");
            exit();
        } else {
           echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Add New Product</h2>
            <?php if(isset($_GET['success'])){ ?>
                <div class="alert">Product uploaded successfully !</div>
           <?php } ?>
        <form method="POST" enctype="multipart/form-data" >
            <label>Product Name:</label>
            <input type="text" name="product_name" required><br>

            <label>Price:</label>
            <input type="text" name="product_price" required><br>

            <label>Detail:</label>
            <textarea name="product_detail" required></textarea><br>

            <label>Category:</label>
            <select name="product_category" required>
                <option value="cone">Cone</option>
                <option value="kulfi">Kulfi</option>
                <option value="sundae">Sundae</option>
                <option value="familypack">Family Pack</option>
            </select><br>

            <label>Upload Image:</label>
            <input type="file" name="product_image" accept="image/*" required><br>

            <button type="submit" name="submit">Add Product</button>
        </form>
        </div>
    </div>
</body>
</html>