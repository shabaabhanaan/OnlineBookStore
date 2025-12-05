<?php

include '../../db.php';

session_start();

// If user is already logged in, redirect to booklist.php
if (isset($_SESSION['user'])) {
    header("Location: ../booklist.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $email;
            header("Location: ../booklist.php"); // Redirect after successful login
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}

?>

<!-- ========== STYLE ========== -->
<style>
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
        box-shadow: 0 0 12px rgba(0, 0, 0, 0.4);
        text-align: center;
    }

    .login-container h2 {
        margin-bottom: 20px;
        color: #d81b60;
        font-weight: 600;
    }

    .login-container input {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 6px;
        border: none;
        outline: none;
        background: #2c2c2c;
        color: #f5f5f5;
        font-size: 14px;
    }

    .login-container input::placeholder {
        color: #bdbdbd;
    }

    .login-container button {
        width: 100%;
        padding: 12px;
        background: #d81b60;
        border: none;
        border-radius: 6px;
        color: #ffffff;
        font-size: 15px;
        margin-top: 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-container button:hover {
        background: #e91e63;
    }

    .error-msg {
        color: #ff5252;
        margin-bottom: 10px;
        font-size: 14px;
    }
    .header {
    background: #121212;
    padding: 1rem 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.6);
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* Navigation Layout */
.nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1400px;
    margin: 0 auto;
}

/* Logo */
.logo {
    font-size: 1.8rem;
    font-weight: 700;
    color: #d81b60;
    letter-spacing: 1px;
}

/* Nav Links */
.nav-links {
    list-style: none;
    display: flex;
    gap: 2.5rem;
}

.nav-links a {
    text-decoration: none;
    color: #eaeaea;
    font-weight: 500;
    transition: 0.3s ease;
    padding-bottom: 3px;
    border-bottom: 2px solid transparent;
}

.nav-links a:hover {
    color: #d81b60;
    border-bottom: 2px solid #d81b60;
}

/* Search Bar */
.search-bar input {
    background: #1e1e1e;
    border: 1px solid #333;
    padding: 0.6rem 1rem;
    border-radius: 50px;
    color: #dcdcdc;
    width: 180px;
    transition: 0.3s;
}

.search-bar input::placeholder {
    color: #888;
}

.search-bar input:focus {
    width: 240px;
    outline: none;
    border-color: #d81b60;
}

</style>
<!-- ========== END STYLE ========== -->
<header class="header">
    <nav class="nav">
        <div class="logo">BookVault</div>
        <ul class="nav-links">
            <li><a href="../../index.php">Home</a></li>
            <li><a href="featured.php">Featured</a></li>
            <li><a href="collections.php">Collections</a></li>
           <li><a href="../review/reviews.php">Reviews</a></li>

            <li><a href="contact.php">Contact</a></li>
            <li><a href="pages/login/login.php">Login</a></li>
        </ul>
        <div class="search-bar">
            <input type="text" placeholder="Search books...">
        </div>
    </nav>
</header>

<div class="login-container">
    <h2>Login</h2>

    <?php if (!empty($error)) { ?>
        <p class="error-msg"><?php echo $error; ?></p>
    <?php } ?>

    <form action="" method="POST">
        <input type="email" name="email" placeholder="Enter email" required>
        <input type="password" name="password" placeholder="Enter password" required>
        <button type="submit">Login</button>
    </form>

    <p style="margin-top: 15px; text-align:center;">
        Don't have an account? 
        <a href="register.php" style="color:#d81b60; text-decoration:none;">Register here</a>
    </p>
</div>

<?php include '../../components/footer.php'; ?>
