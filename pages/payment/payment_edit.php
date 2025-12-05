<?php
include '../../db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM payments WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $book_name = $_POST['book_name'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $total = $price * $qty;

       mysqli_query($conn, "UPDATE payments SET fullname='$fullname', email='$email', address='$address',
        book_name='$book_name', price='$price', qty='$qty', total='$total', payment_method='$payment_method' WHERE id=$id");

header("Location: payment_list.php");

}
?>

<form method="POST">
    <input type="text" name="fullname" value="<?= $row['fullname'] ?>" required><br>
    <input type="email" name="email" value="<?= $row['email'] ?>" required><br>
    <input type="text" name="address" value="<?= $row['address'] ?>" required><br>
    <input type="text" name="book_name" value="<?= $row['book_name'] ?>" required><br>
    <input type="number" name="price" value="<?= $row['price'] ?>" required><br>
    <input type="number" name="qty" value="<?= $row['qty'] ?>" required><br>
    <select name="payment_method" required>
        <option value="card" <?= $row['payment_method']=='card'?'selected':'' ?>>Credit / Debit Card</option>
        <option value="cod" <?= $row['payment_method']=='cod'?'selected':'' ?>>Cash on Delivery</option>
        <option value="bank" <?= $row['payment_method']=='bank'?'selected':'' ?>>Bank Transfer</option>
    </select><br>
    <button type="submit" name="update">Update Payment</button>
</form>