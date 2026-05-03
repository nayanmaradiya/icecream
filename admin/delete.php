<?php
include("adminheader.php");
include("../client/dbconnect.php");

// Delete product
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM icecream WHERE id=$id");
    header("Location: delete.php?msg=deleted");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .container { max-width: 100%; margin: auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);}
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: center; }
        th { background: red; color: white; }
        img { width: 60px; height: 60px; border-radius: 8px; }
        a { text-decoration: none; padding: 6px 12px; border-radius: 6px; }
        .delete { background: red; color: white; }
        .edit { background: #0088ffff; color: white; }
        .msg { text-align: center; margin-bottom: 15px; color: green; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>Manage Products</h2>

    <?php if(isset($_GET['msg'])) { ?>
        <div class="msg">Product <?php echo $_GET['msg']; ?> successfully!</div>
    <?php } ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
            <th>Edit & Delete</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM icecream ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>".$row['id']."</td>
                <td><img src='../client/image/".$row['product_image']."'></td>
                <td>".$row['product_name']."</td>
                <td>₹".$row['product_price']."</td>
                <td>".$row['product_category']."</td>
                <td>".$row['product_detail']."</td>
                <td>
                    <a class='edit' href='edit.php?id=".$row['id']."'>Edit</a>
                    <a class='delete' href='delete.php?delete=".$row['id']."' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>