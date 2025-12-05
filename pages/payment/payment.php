<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Online Bookstore</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1350&q=80') no-repeat center center/cover;
            position: relative;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(0, 0, 0, 0.4);
            z-index: 0;
        }

        .container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
            max-width: 500px;
            width: 100%;
            padding: 40px;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255,255,255,0.6);
            color: #333;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .back-btn:hover { background: rgba(255,255,255,0.8); }

        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #fff; font-size: 28px; margin-bottom: 5px; }
        .header p { color: #f0f0f0; font-size: 14px; }

        .success-message, .error-message {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        .success-message { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
        .success-message a { color: #155724; font-weight: bold; text-decoration: none; }
        .success-message a:hover { text-decoration: underline; }
        .error-message { background: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }

        .form-group { margin-bottom: 20px; }
        label { display: block; color: #fff; font-weight: 600; margin-bottom: 8px; font-size: 14px; }

      input[type="text"],
input[type="email"],
input[type="number"],
select {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 10px;
    font-size: 15px;
    transition: all 0.3s ease;
    background: rgba(255,255,255,0.2);
    color: #fff; /* user input text */
}

/* Make placeholder visible */
input::placeholder,
select::placeholder {
    color: rgba(255, 255, 255, 0.7); /* lighter white for placeholders */
    opacity: 1; /* ensures it works in all browsers */
}

input:focus::placeholder,
select:focus::placeholder {
    color: rgba(255, 255, 255, 0.6);
}

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23fff' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
            color: #fff;
        }

        button[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, rgba(102,126,234,0.9) 0%, rgba(118,75,162,0.9) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        button[type="submit"]:active { transform: translateY(0); }

        .book-icon { font-size: 48px; margin-bottom: 10px; color: #fff; }

        @media (max-width: 600px) {
            .container { padding: 25px; }
            .header h1 { font-size: 24px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <button class="back-btn" onclick="window.history.back();">← Back</button>
        <div class="header">
            <div class="book-icon">📚</div>
            <h1>Complete Your Order</h1>
            <p>Secure payment for your books</p>
        </div>

        <?php
        include "../../db.php";

        if(isset($_POST['submit'])){
            $fullname = $_POST['fullname'];
            $email = $_POST['email'];
            $address = $_POST['address'];
            $book_name = $_POST['book_name'];
            $price = $_POST['price'];
            $qty = $_POST['qty'];
            $total = $price * $qty;
            $payment_method = $_POST['payment_method']; 

            $insert = "INSERT INTO payments (fullname,email,address,book_name,price,qty,total,payment_method)
                        VALUES('$fullname','$email','$address','$book_name','$price','$qty','$total','$payment_method')";

            if(mysqli_query($conn,$insert)){
                echo "<div class='success-message'>✓ Payment recorded successfully! <a href='payment_list.php'>View Payments</a></div>";
            } else {
                echo "<div class='error-message'>Error: ".mysqli_error($conn)."</div>";
            }
        }
        ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="your@email.com" required>
            </div>

            <div class="form-group">
                <label for="address">Delivery Address</label>
                <input type="text" id="address" name="address" placeholder="Enter your complete address" required>
            </div>

            <div class="form-group">
                <label for="book_name">Book Name</label>
                <input type="text" id="book_name" name="book_name" placeholder="Enter book title" required>
            </div>

            <div class="form-group">
                <label for="price">Price per Book ($)</label>
                <input type="number" id="price" name="price" placeholder="0.00" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="qty">Quantity</label>
                <input type="number" id="qty" name="qty" placeholder="1" min="1" required>
            </div>

            <div class="form-group">
                <label for="payment_method">Payment Method</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="">Select Payment Method</option>
                    <option value="card">💳 Credit Card</option>
                    <option value="cod">💵 Cash on Delivery</option>
                    <option value="bank">🏦 Bank Transfer</option>
                </select>
            </div>

            <button type="submit" name="submit">🔒 Complete Payment</button>
        </form>
    </div>
</body>
</html>
