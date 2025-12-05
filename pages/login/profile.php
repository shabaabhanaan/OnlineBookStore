<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include '../../db.php';
$email = $_SESSION['user'];

// Fetch User Details
$userData = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
?>

<?php include '../../components/header.php'; ?>


<style>
    body {
        background: #121212;
        font-family: Arial, sans-serif;
        color: #fff;
        margin: 0;
        padding: 0;
    }

    .profile-container {
        width: 450px;
        margin: 60px auto;
        background: #1e1e1e;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 12px rgba(0,0,0,0.4);
        text-align: center;
    }

    .profile-container h2 {
        color: #d81b60;
        margin-bottom: 20px;
    }

    .profile-pic {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 3px solid #d81b60;
        margin-bottom: 15px;
        object-fit: cover;
    }

    .profile-container label {
        float: left;
        margin-top: 15px;
        font-size: 14px;
        color: #ccc;
    }

    .profile-container input {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border-radius: 6px;
        border: none;
        background: #2c2c2c;
        color: #fff;
    }

    .save-btn {
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
        background: #d81b60;
        color: #fff;
        transition: 0.3s;
    }

    .save-btn:hover {
        background: #e91e63;
    }
</style>


<div class="profile-container">
    <h2>My Profile</h2>

    <!-- Profile Picture -->
    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="profile-pic">

    <form method="POST">

        <label>Email</label>
        <input type="text" value="<?php echo $userData['email']; ?>" disabled>

        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="Enter your full name">

        <label>Phone Number</label>
        <input type="text" name="phone" placeholder="Enter phone number">

        <label>Address</label>
        <input type="text" name="address" placeholder="Enter address">

        <button class="save-btn" type="submit">Save Changes</button>
    </form>
</div>


<?php include '../../components/footer.php'; ?>
