<?php
include '../../components/header.php';
include '../../db.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM contacts WHERE id=$id");
$contact = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message_text = $_POST['message'];

    if ($conn->query("UPDATE contacts SET name='$name', email='$email', message='$message_text' WHERE id=$id")) {
        $success = "Message updated successfully!";
    } else {
        $error = "Error: ".$conn->error;
    }
}
?>

<div class="container">
    <h2>Edit Contact Message</h2>

    <?php if(!empty($error)) echo '<p class="error">'.$error.'</p>'; ?>
    <?php if(!empty($success)) echo '<p class="success">'.$success.'</p>'; ?>

    <form method="POST">
        <input type="text" name="name" value="<?php echo $contact['name']; ?>" required>
        <input type="email" name="email" value="<?php echo $contact['email']; ?>" required>
        <textarea name="message" rows="5" required><?php echo $contact['message']; ?></textarea>
        <button type="submit">Update Message</button>
    </form>
</div>
