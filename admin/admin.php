<link rel="stylesheet" href="admin.css">

   <!-- admin login -->
<div class="login-container">
        <div class="login-box">
        <h1>Admin Login</h1>
        <form action="admindashboard.php" method="post">
            <div class="input">
                <label for="username">Name</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="input">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" name="login" >Login</button>
        </form>
        </div>
    </div>

