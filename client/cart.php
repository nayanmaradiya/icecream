<?php
include 'header.php';
include("../client/dbconnect.php");

if (!isset($_SESSION['name'])) {
    echo "<script>
        alert('Please login first!');
        window.location.href='form/login.php';
    </script>";
    exit;
}

$user_name = $_SESSION['name'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $removeId = intval($_POST['remove_id']);
        mysqli_query($conn, "DELETE FROM cart WHERE product_id='$removeId' AND user_name='$user_name'");
    }

    if (isset($_POST['update_id']) && isset($_POST['update_quantity'])) {
        $updateId = intval($_POST['update_id']);
        $updateQuantity = intval($_POST['update_quantity']);
        if ($updateQuantity > 0) {
            mysqli_query($conn, "UPDATE cart SET product_quantity='$updateQuantity'
                                 WHERE product_id='$updateId' AND user_name='$user_name'");
        }
    }
}

$result = mysqli_query($conn, "SELECT * FROM cart WHERE user_name='$user_name'");
?>


<html>
<head>
    <title>Ice Cream Cart</title>
    <style>h2{text-align: center; margin-top: 20px; color: red;}
    table { width: 90%; margin: 30px auto; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background:red; color: #fff; }
        img { width: 60px; height: 60px; object-fit: cover; }
        .remove-btn { background:red; color: #fff; border: none; padding: 5px 12px; cursor: pointer; text-decoration-line: none;}
        .update-btn { background: red; color: #fff; border: none; padding: 5px 12px; cursor: pointer; }
</style>
</head>

    <h2>Your Cart</h2>
<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <tr>
        <th>Category</th>
        <th>Image</th>
        <th>Name</th>
        <th>Price (₹)</th>
        <th>Quantity</th>
        <th>Subtotal (₹)</th>
        <th>Action</th>
    </tr>

    <?php
    $total = 0;
    while ($row = mysqli_fetch_assoc($result)):
        $subtotal = $row['product_price'] * $row['product_quantity'];
        $total += $subtotal;
    ?>
    <tr>
        <td><?php echo $row['product_category']; ?></td>
        <td><img src="../client/image/<?php echo $row['product_image']; ?>" width="80"></td>
        <td><?php echo $row['product_name']; ?></td>
        <td>₹<?php echo $row['product_price']; ?></td>
        <td>
            <form action="cart.php" method="POST">
                <input type="hidden" name="update_id" value="<?php echo $row['product_id']; ?>">
                <input type="number" name="update_quantity" value="<?php echo $row['product_quantity']; ?>">
                <button type="submit" class="remove-btn">Update</button>
            </form>
        </td>
        <td>₹<?php echo $subtotal; ?></td>
        <td>
            <form action="cart.php" method="POST">
                <input type="hidden" name="remove_id" value="<?php echo $row['product_id']; ?>">
                <button type="submit" class="remove-btn">Remove</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>

    <tr>
        <td colspan="6" align="right"><strong>Total:</strong></td>
        <td colspan="2">₹<?php echo $total; ?></td>
    </tr>
</table>

</html>

