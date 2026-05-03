<?php
include("../client/dbconnect.php");
include("header.php");



$category = "cone";
$query = "SELECT * FROM icecream WHERE `product_category`='$category'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cone Ice Cream</title>
</head>
<body>
    <h2 class="flever_titel">Cone Ice Cream</h2>
    <h class="flever_text">All Cone Flavors</h>

    <div class="flever-container">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                
    <div class="flever">
    <img src="../client/image/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']; ?>">
    <div>
        <h3 class="flever_text"><?php echo $row['product_name']; ?></h3>
        <p class="price">₹<?php echo $row['product_price']; ?></p>
       

        <?php if(isset($_SESSION['name'])): ?>
            <form action="add_to_cart.php" method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>">
                <input type="hidden" name="product_price" value="<?php echo $row['product_price']; ?>">
                <input type="hidden" name="product_image" value="<?php echo $row['product_image']; ?>">
                <input type="hidden" name="product_category" value="<?php echo $row['product_category']; ?>">
                <!-- <input type="hidden" name="quantity" value="1"> default qty hidden -->
                  <input type="number" name="quantity" min="1" value="1" class="qty">
                
                <button type="submit" class="btn">Add to Cart</button>
            </form>
        <?php else: ?>
            <!-- agar login nahi hai to -->
             <a class="quantity"><input type="number" name="quantity" min="1" value="1" class="qty"></a>
            <a href="form/login.php" class="btn">Add to Cart</a>
        <?php endif; ?>
    </div>
</div>


                <?php
            }
        } else {
            echo "<p style='text-align:center;'>No products found in this category.</p>";
        }
        ?>
    </div>
</body>
</html>
