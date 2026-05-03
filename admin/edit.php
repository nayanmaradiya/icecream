<link rel="stylesheet" type="text/css" href="style.css">
<?php
include("../client/dbconnect.php");
include("adminheader.php");
$id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM icecream WHERE id=$id"));

if(isset($_POST['update'])){
    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    $category = $_POST['product_category'];
    $detail = $_POST['product_detail'];

    // Check
    if(!empty($_FILES['product_image']['name'])){
        $image = $_FILES['product_image']['name'];
        $folder = "../uploads/".$image;
        move_uploaded_file($name,$folder);
    } else {
        $image = $product['product image'];
    }

    mysqli_query($conn, "UPDATE icecream SET `product_name`='$name', `product_price`='$price', `product_category`='$category', `product_detail`='$detail', `product_image`='$image' WHERE id=$id");
    header("Location: delete.php?msg=updated");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
</head>
<body>
<div class="login-container">
    <div class="login-box">
    <h2>Edit Product</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>" required>
        <input type="number" name="product_price" value="<?php echo $product['product_price']; ?>" required>
         <textarea name="product_detail" rows="4"><?php echo $product['product_detail']; ?></textarea><br>
         <select name="product_category" required>
            <option value="cone" <?php if($product['product_category']=="cone") echo "selected"; ?>>Cone</option>
            <option value="sundae" <?php if($product['product_category']=="sundae") echo "selected"; ?>>sundae</option>
            <option value="kulfi" <?php if($product['product_category']=="kulfi") echo "selected"; ?>>Kulfi</option>
            <option value="familypack" <?php if($product['product_category']=="familypack") echo "selected"; ?>>Family Pack</option>
        </select><br>
        <input type="file" name="product_image">
        
           
        <button type="submit" name="update">Update</button>
    </form>
    </div>
</div>
</body>
</html>