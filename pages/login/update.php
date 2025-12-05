<?php
include '../../database/db.php';

$id = $_GET['id'];
$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $conn->query("UPDATE users SET email='$email' WHERE id=$id");
    $message = "Updated successfully!";
}
?>

<h2 style="text-align:center; color:white;">Update User</h2>

<form method="POST" style="width:300px; margin:auto; color:white;">
    <input type="email" name="email" value="<?php echo $user['email']; ?>" style="width:100%; padding:10px;">
    <button type="submit" style="margin-top:10px;">Save</button>
</form>

<p style="text-align:center; color:lightgreen;"><?php echo $message; ?></p>
