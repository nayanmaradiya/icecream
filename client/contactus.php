<?php 
include "header.php"; 
include "dbconnect.php";

if (!isset($_SESSION['name'])) {
    echo "<script>
        alert('Please login first!');
        window.location.href='form/login.php';
    </script>";
    exit;
}

if (isset($_POST['send'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO contact_us (name, email, phone, message) 
              VALUES ('$name', '$email', '$phone', '$message')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Message Sent Successfully!'); window.location.href='contactus.php';</script>";
    } else {
        echo "<script>alert('Something went wrong!'); window.location.href='contact.php';</script>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="contact-section">
  <div class="contact-box">
    <h2>CONTACT</h2>
    <form method="POST" action="">
      <input type="text" name="name" placeholder="Enter Name" required>
      <input type="email" name="email" placeholder="Enter Email" required>
      <input type="tel" name="phone" placeholder="Enter Contact Number" required maxlength="10" id="phone" minlength="10" pattern="[1-9]{1}[0-9]{9}" title="Please enter a valid 10-digit phone number starting with 1-9.">
      <textarea name="message" placeholder="Enter Your Message" required></textarea>
      <button type="submit" name="send">SEND</button>
    </form>
  </div>
</div>

<?php include "footer.php"; ?>
