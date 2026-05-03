<link rel="stylesheet" href="admin.css">
<?php include 'adminheader.php' ?>
<?php
$conn = new mysqli("localhost", "root", "", "brothers_icecream");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $conn->query("DELETE FROM user WHERE id = $delete_id");
    header("Location: user.php"); 
    exit;
}


$result = $conn->query("SELECT * FROM user ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - User Panel</title>
</head>
<body>
<form class="t2">
<h2>Registered Users</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>M.Number</th>
        <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['user_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['number']; ?></td>
            <td><a href="user.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?');">Delete</a></td>
        </tr>
    <?php } ?>
</table>
</form>
</body>
</html>