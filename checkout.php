<?php
session_start();
include 'includes/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// PROCESS ORDER AFTER FORM SUBMISSION
if (isset($_POST['place_order'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment = $_POST['payment'];

    // Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, customer_name, phone, address, payment_method) 
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("idssss", $user_id, $total, $name, $phone, $address, $payment);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert items
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");

    foreach ($_SESSION['cart'] as $id => $item) {
        $item_stmt->bind_param("iiid", $order_id, $id, $item['quantity'], $item['price']);
        $item_stmt->execute();
    }

    // Reduce stock
    $stock_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
    foreach ($_SESSION['cart'] as $id => $item) {
        $stock_stmt->bind_param("ii", $item['quantity'], $id);
        $stock_stmt->execute();
    }

    // Clear cart
    unset($_SESSION['cart']);

    echo "<script>alert('Order placed successfully!'); window.location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | Grocify</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .checkout-form {
            background: #fff;
            width: 70%;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .checkout-form input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .checkout-btn {
            background: #00897b;
            color: #fff;
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }
        .checkout-btn:hover {
            background: #00695c;
        }
    </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h2>Checkout</h2>

    <!-- ORDER SUMMARY -->
    <h3>Order Summary</h3>

    <table class="cart-table">
        <tr>
            <th>Item</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        <?php foreach ($_SESSION['cart'] as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td>Rs. <?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>Rs. <?= number_format($item['price'] * $item['quantity'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Total: Rs. <?= number_format($total, 2) ?></h3>

    <!-- USER DETAILS FORM -->
    <div class="checkout-form">
        <h3>Enter Your Details</h3>

        <form method="POST">

            <label>Full Name:</label>
            <input type="text" name="name" required>

            <label>Phone Number:</label>
            <input type="text" name="phone" required>

            <label>Delivery Address:</label>
            <textarea name="address" rows="3" required></textarea>

            <label>Payment Method:</label>
            <select name="payment" required>
                <option value="Cash on Delivery">Cash on Delivery</option>
                <option value="UPI">UPI</option>
                <option value="Card Payment">Card Payment</option>
            </select>

            <button type="submit" name="place_order" class="checkout-btn">Place Order</button>

        </form>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>
