<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include '../../database/db.php';

// DELETE USER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: dashboard.php");
}
?>

<h2 style="color:white; text-align:center;">Registered Users</h2>

<table border="1" width="60%" style="margin:auto; color:white;">
<tr>
    <th>ID</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php 
$users = $conn->query("SELECT * FROM users");

while ($row = $users->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
        <a href="update.php?id=<?php echo $row['id']; ?>" style="color:yellow;">Edit</a> |
        <a href="dashboard.php?delete=<?php echo $row['id']; ?>" style="color:red;" onclick="return confirm('Delete user?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
