<?php
include '../../components/header.php';
include '../../db.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Handle delete request
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM contacts WHERE id=$id");
    header("Location: contact_list.php");
}

// Fetch all contacts
$result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
?>

<style>
body { background: #121212; color: #fff; font-family: Arial, Helvetica, sans-serif; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { padding: 10px; border: 1px solid #2c2c2c; text-align: left; }
th { background: #1e1e1e; color: #d81b60; }
a { color: #d81b60; text-decoration: none; }
a:hover { text-decoration: underline; }
</style>

<div class="container">
    <h2>Contact Messages</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()){
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['email']."</td>";
                echo "<td>".$row['message']."</td>";
                echo "<td>
                        <a href='contact_edit.php?id=".$row['id']."'>Edit</a> | 
                        <a href='contact_list.php?delete=".$row['id']."' onclick=\"return confirm('Are you sure?')\">Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No messages found!</td></tr>";
        }
        ?>
    </table>
</div>

<?php include '../../components/footer.php'; ?>
