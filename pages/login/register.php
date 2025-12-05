<?php include '../../components/header.php'; ?>
<?php
include '../../db.php'; // your DB connection

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert user into database
        $sql = "INSERT INTO users (email, password) VALUES ('$email', '$hashed_password')";

        if ($conn->query($sql)) {
            $message = "User registered successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<style>
/* same styling as login */
body {
    font-family: Arial, Helvetica, sans-serif;
    background: #121212; 
    margin: 0; 
    padding: 0; 
    color: #fff;
}
.login-container {
    width: 350px;
    margin: 120px auto;
    background: #1e1e1e;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 0 12px rgba(0,0,0,0.4);
    text-align: center;
}
.login-container h2 { 
    color: #d81b60; 
    margin-bottom: 20px;
}
.login-container input {
    width: 100%; 
    padding: 10px; 
    margin: 10px 0;
    border-radius: 6px; 
    background: #2c2c2c; 
    border: none; 
    color: #fff;
}
button {
    width: 100%; 
    padding: 12px; 
    background: #d81b60;
    border: none; 
    border-radius: 6px; 
    color: #fff; 
    cursor: pointer;
    font-size: 15px;
}
button:hover { 
    background: #e91e63; 
}
.error-msg {
    color: #ff5252;
    margin-bottom: 10px;
}
.success-msg {
    color: #4caf50;
    margin-bottom: 10px;
}
</style>

<div class="login-container">
    <h2>Register</h2>

    <?php if (!empty($error)) { ?>
        <p class="error-msg"><?php echo $error; ?></p>
    <?php } ?>

    <?php if (!empty($message)) { ?>
        <p class="success-msg"><?php echo $message; ?></p>
    <?php } ?>

    <form action="" method="POST">
        <input type="email" name="email" placeholder="Enter email" required>
        <input type="password" name="password" placeholder="Enter password" required>
        <input type="password" name="confirm_password" placeholder="Confirm password" required>
        <button type="submit">Register</button>
    </form>

    <p style="margin-top: 15px; text-align:center;">
        Already have an account? 
        <a href="login.php" style="color:#d81b60; text-decoration:none;">Login here</a>
    </p>
</div>

<?php include '../../components/footer.php'; ?>
