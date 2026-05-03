<?php 
session_start();
?>
<link rel="stylesheet" type="text/css" href="style.css">
<nav>
<div class="head">
    <div class="head-main">
        <img class="logo" src="image/logo.png">
    </div>
    <?php if(isset($_SESSION['name'])): ?>
            <span class="manu1" >
                Hello, <?php echo $_SESSION['name']; ?>
            </span>
        <?php endif; ?>
    <div class="head-list">

        

        <a class="manu" href="index.php" id="home">Home</a>
        <li>
            <a class="manu" href="icecream.php">Icecream</a>
            <ul class="dropdown">
                <li><a href="cone.php">Cone</a></li>
                <li><a href="familypack.php">Family Pack</a></li>
                <li><a href="kulfi.php">Kulfi</a></li>
                <li><a href="sundae.php">Sundae</a></li>
            </ul>
        </li>
        <a class="manu" href="aboutus.php">About us</a>
        <a class="manu" href="contactus.php">Contact us</a>
        <a class="manu" href="cart.php">Cart</a>

        <?php if(isset($_SESSION['name'])): ?>
            <a class="manu" href="form/logout.php" style="color:red; font-weight:bold;">Logout</a>
        <?php else: ?>
            <!-- Agar login nahi hai to -->
            <a class="manu" href="form/login.php">Login</a>
        <?php endif; ?>

    </div>
</div>
</nav>
