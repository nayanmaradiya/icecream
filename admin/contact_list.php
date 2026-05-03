<?php
include("../client/dbconnect.php");
include("adminheader.php");


if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM contact_us WHERE id='$delete_id'");
    echo "<script>alert('Message deleted successfully!'); window.location.href='contact_list.php';</script>";
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM contact_us ORDER BY created_at DESC");
?>
<link rel="stylesheet" href="admin.css">
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Contact Messages</title>
</head>
<body>
    <form class="t2">
<div class="container">
    <h2>Contact Messages</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['message']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <a href="contact_list.php?delete_id=<?php echo $row['id']; ?>" 
                   class="delete-btn"
                   onclick="return confirm('Are you sure you want to delete this message?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
    </form>
</body>
</html>
