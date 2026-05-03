<link rel="stylesheet" type="text/css" href="style.css">

<div class="register-container">
  <div class="register-box">
    <h2>REGISTER</h2>
  <form action="insert.php" method="POST" onsubmit="return validatePhone();">
    <input type="text" name="user_name" placeholder="Enter Name" required>
    <input type="email" name="email" placeholder="Enter Email" required>
    <input type="text" id="phone" name="number" placeholder="Enter Phone Number" required maxlength="10" id="phone" minlength="10" pattern="[1-9]{1}[0-9]{9}" title="Please enter a valid 10-digit phone number starting with 1-9.">
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit" name="submit">REGISTER</button>
    <p>Already registered? <a href="login.php">Login</a></p>
  </form>
  </div>
</div>

