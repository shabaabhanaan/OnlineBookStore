<?php
include '../../components/header.php';
include '../../db.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message_text = $_POST['message'];

    $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message_text')";
    if ($conn->query($sql)) {
        $success = "Message sent successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<style>
body { background: #121212; color: #fff; font-family: Arial, Helvetica, sans-serif; }
.container { max-width: 600px; margin: 50px auto; background: #1e1e1e; padding: 20px; border-radius: 8px; }
input, textarea { width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: none; background: #2c2c2c; color: #fff; }
button { padding: 12px 20px; background: #d81b60; border: none; border-radius: 6px; color: #fff; cursor: pointer; }
button:hover { background: #e91e63; }
.error { color: #ff5252; }
.success { color: #4caf50; }
</style>

<div class="container">
    <h2>Contact Us</h2>

    <?php if(!empty($error)) echo '<p class="error">'.$error.'</p>'; ?>
    <?php if(!empty($success)) echo '<p class="success">'.$success.'</p>'; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</div>

<?php include '../../components/footer.php'; ?>
