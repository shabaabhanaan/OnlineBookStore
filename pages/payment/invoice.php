<?php
session_start();
include "../../db.php";

// Redirect if user is not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login/login.php");
    exit;
}

$user_email = $_SESSION['user'];

// Get order ID from URL
if (!isset($_GET['id'])) {
    echo "No order selected.";
    exit;
}

$order_id = intval($_GET['id']);

// Fetch order details
$stmt = $conn->prepare("SELECT * FROM payments WHERE id = ? AND email = ?");
$stmt->bind_param("is", $order_id, $user_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Order not found.";
    exit;
}

$order = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice Summary<?php echo $order['id']; ?></title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f1f2f6; padding: 20px; }
.invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
h1, h2 { text-align: center; color: #333; margin-bottom: 20px; }
h2 { font-weight: normal; }
table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
th { background: #667eea; color: white; }
.total { text-align: right; font-weight: bold; font-size: 18px; }
a.back, button.print { display: inline-block; margin: 10px auto; text-align: center; padding: 10px 15px; background: #764ba2; color: white; text-decoration: none; border-radius: 6px; cursor: pointer; border: none; font-size: 14px; }
a.back:hover, button.print:hover { background: #667eea; }
.text-center { text-align: center; }
@media print {
    a.back, button.print { display: none; }
}
</style>
</head>
<body>

<div class="invoice-box">
    <h1>BookVault</h1>
    <h2>Invoice Summary <?php echo $order['id']; ?></h2>

    <table>
        <tr>
            <th>Book Name</th>
            <td><?php echo htmlspecialchars($order['book_name']); ?></td>
        </tr>
        <tr>
            <th>Price ($)</th>
            <td><?php echo number_format($order['price'], 2); ?></td>
        </tr>
        <tr>
            <th>Quantity</th>
            <td><?php echo $order['qty']; ?></td>
        </tr>
        <tr>
            <th>Total ($)</th>
            <td><?php echo number_format($order['total'], 2); ?></td>
        </tr>
        <tr>
            <th>Payment Method</th>
            <td><?php echo ucfirst($order['payment_method']); ?></td>
        </tr>
      
        <tr>
            <th>Email</th>
            <td><?php echo $order['email']; ?></td>
        </tr>
    </table>

    <div class="total">Grand Total: $<?php echo number_format($order['total'], 2); ?></div>

    <div class="text-center">
        <button class="print" onclick="window.print()">📄 Download / Print PDF</button>
        <a href="myorders.php" class="back">← Back to My Orders</a>
    </div>
</div>

</body>
</html>
