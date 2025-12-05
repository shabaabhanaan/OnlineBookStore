<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Records - Online Bookstore</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            font-size: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-add {
            background: white;
            color: #667eea;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
        }

        .table-container {
            padding: 40px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: #f8f9fa;
        }

        th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
            font-size: 14px;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .no-data-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-card {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge-cod {
            background: #fff3e0;
            color: #f57c00;
        }

        .badge-bank {
            background: #e8f5e9;
            color: #388e3c;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-edit {
            background: #667eea;
            color: white;
        }

        .btn-edit:hover {
            background: #5568d3;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #ef5350;
            color: white;
        }

        .btn-delete:hover {
            background: #e53935;
            transform: translateY(-1px);
        }

        .price {
            font-weight: 600;
            color: #333;
        }

        .total {
            font-weight: 700;
            color: #667eea;
            font-size: 15px;
        }

        .stats {
            display: flex;
            gap: 20px;
            padding: 30px 40px;
            background: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
        }

        .stat-card {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .stat-label {
            color: #999;
            font-size: 13px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            color: #333;
            font-size: 24px;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .table-container {
                padding: 20px;
            }

            .stats {
                flex-direction: column;
                padding: 20px;
            }

            table {
                font-size: 13px;
            }

            th, td {
                padding: 10px 8px;
            }

            .actions {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    include "../../db.php";

    $result = mysqli_query($conn, "SELECT * FROM payments ORDER BY id DESC");

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    // Calculate stats
    $total_payments = mysqli_num_rows($result);
    $total_revenue = 0;
    $temp_result = mysqli_query($conn, "SELECT SUM(total) as revenue FROM payments");
    if($temp_result && $row = mysqli_fetch_assoc($temp_result)) {
        $total_revenue = $row['revenue'] ?? 0;
    }
    ?>

    <div class="container">
        <div class="header">
            <h2>📊 Payment Records</h2>
            <a href="payment.php" class="btn-add">+ New Payment</a>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">Total Payments</div>
                <div class="stat-value"><?= $total_payments ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">$<?= number_format($total_revenue, 2) ?></div>
            </div>
        </div>

        <div class="table-container">
            <?php if(mysqli_num_rows($result) > 0){ ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Email</th>
                            <th>Book Title</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Payment Method</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)){ ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['fullname']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['book_name']) ?></td>
                            <td class="price">$<?= number_format($row['price'], 2) ?></td>
                            <td><?= $row['qty'] ?></td>
                            <td class="total">$<?= number_format($row['total'], 2) ?></td>
                            <td>
                                <?php
                                $method = $row['payment_method'];
                                $badge_class = 'badge ';
                                $icon = '';
                                
                                if($method == 'card') {
                                    $badge_class .= 'badge-card';
                                    $icon = '💳';
                                    $text = 'Credit Card';
                                } elseif($method == 'cod') {
                                    $badge_class .= 'badge-cod';
                                    $icon = '💵';
                                    $text = 'Cash on Delivery';
                                } elseif($method == 'bank') {
                                    $badge_class .= 'badge-bank';
                                    $icon = '🏦';
                                    $text = 'Bank Transfer';
                                } else {
                                    $text = $method;
                                }
                                ?>
                                <span class="<?= $badge_class ?>"><?= $icon ?> <?= $text ?></span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="payment_edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                                    <a href="payment_delete.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-delete" 
                                       onclick="return confirm('Are you sure you want to delete this payment record?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class="no-data">
                    <div class="no-data-icon">📭</div>
                    <h3>No Payment Records Found</h3>
                    <p style="margin-top: 10px; color: #666;">Start by adding your first payment record.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>