<? include 'insert.php' ?>
<link rel="stylesheet" type="text/css" href="style.css">
<div class="login-container" >
  <div class="login-box">
    <h2>LOGIN</h2>
    <form action="login_check.php" method="POST">
    <input type="text" name="user_name" placeholder="Enter Name" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit" name="login">LOGIN</button>
    <p>Don't have an account? <a href="register.php">Register</a></p>
    </form>
  </div>
</div>