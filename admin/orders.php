<link rel="stylesheet" type="text/css" href="admin.css">
<?php
include("../client/dbconnect.php");
include("adminheader.php");


//Order Delete
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM cart WHERE id='$deleteId'");
    echo "<script>
            alert('Order Deleted Successfully!');
            window.location.href='orders.php';
          </script>";
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM cart ORDER BY product_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Orders</title>
</head>
<body>
    <form class="t2">
    <h2>All Orders</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Product</th>
            <th>Category</th>
            <th>Price (₹)</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['product_id']; ?></td>
            <td><?php echo $row['user_name']; ?></td>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['product_category']; ?></td>
            <td>₹<?php echo $row['product_price']; ?></td>
            <td><?php echo $row['product_quantity']; ?></td>
            <td>₹<?php echo $row['product_price'] * $row['product_quantity']; ?></td>
            <td>
                <a href="orders.php?delete=<?php echo $row['id']; ?>" 
                   class="delete-btn"
                   onclick="return confirm('you sure delete this order?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    </form>
</body>
</html>
