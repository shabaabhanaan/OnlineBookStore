<?php
$host = "localhost";
$user = "root";
$pass = "1234"; 
$db = "bookstore";

$conn = mysqli_connect("localhost:3307", "root", "1234", "bookstore");


if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
