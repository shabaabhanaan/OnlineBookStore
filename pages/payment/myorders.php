<?php
session_start();
include "../../db.php";

// Redirect if user is not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login/login.php");
    exit;
}

$user_email = $_SESSION['user'];

// Handle cancel order request
if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    $stmt_del = $conn->prepare("DELETE FROM payments WHERE id = ? AND email = ?");
    $stmt_del->bind_param("is", $cancel_id, $user_email);
    $stmt_del->execute();

    if ($stmt_del->affected_rows > 0) {
        $message = "Order #$cancel_id canceled successfully!";
    } else {
        $error = "Unable to cancel order. Please try again.";
    }
}

// Fetch orders
$sql = "SELECT * FROM payments WHERE email = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Orders</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f1f2f6; padding: 20px; }
h2 { text-align: center; margin-bottom: 20px; color: #333; }
table { width: 90%; margin: auto; border-collapse: collapse; box-shadow: 0 4px 12px rgba(0,0,0,0.1); background: #fff; border-radius: 8px; overflow: hidden; }
th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
th { background: #667eea; color: white; }
tr:hover { background: #f1f1f1; }
.no-orders { text-align: center; padding: 20px; color: #555; font-size: 16px; }
a.back { display: block; width: 180px; margin: 20px auto; text-align: center; padding: 10px; background: #764ba2; color: white; text-decoration: none; border-radius: 6px; }
a.back:hover { background: #667eea; }
.button { padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer; color: white; text-decoration: none; display: inline-block; }
.cancel { background: #e74c3c; }
.cancel:hover { background: #c0392b; }
.invoice { background: #2ecc71; margin-left: 5px; }
.invoice:hover { background: #27ae60; }
.message { text-align: center; padding: 10px; color: #155724; background: #d4edda; margin-bottom: 10px; border-radius: 5px; }
.error { text-align: center; padding: 10px; color: #721c24; background: #f8d7da; margin-bottom: 10px; border-radius: 5px; }
</style>
</head>
<body>

<h2>My Orders</h2>

<?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>
<?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

<?php if ($result->num_rows > 0): ?>
<table>
<tr>
<th>#</th>
<th>Book Name</th>
<th>Price ($)</th>
<th>Quantity</th>
<th>Total ($)</th>
<th>Payment Method</th>
<th>Order Date</th>
<th>Actions</th>
</tr>

<?php while ($order = $result->fetch_assoc()): ?>
<tr>
<td><?php echo $order['id']; ?></td>
<td><?php echo htmlspecialchars($order['book_name']); ?></td>
<td><?php echo number_format($order['price'], 2); ?></td>
<td><?php echo $order['qty']; ?></td>
<td><?php echo number_format($order['total'], 2); ?></td>
<td><?php echo ucfirst($order['payment_method']); ?></td>
<td><?php echo $order['booking_date'] ?? 'N/A'; ?></td>
<td>
    <a href="?cancel_id=<?php echo $order['id']; ?>" class="button cancel" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel</a>
    <a href="invoice.php?id=<?php echo $order['id']; ?>" class="button invoice">Invoice</a>
</td>
</tr>
<?php endwhile; ?>

</table>
<?php else: ?>
<div class="no-orders">You have not made any orders yet.</div>
<?php endif; ?>

<a href="../booklist.php" class="back">← Back to Books</a>

</body>
</html>
