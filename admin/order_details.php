<?php
session_start();
include '../includes/db.php';

// Restrict access to admin only
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Check order ID
if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = intval($_GET['id']);

// Get order info
$sql = "
    SELECT 
        o.id, 
        o.total_amount AS total, 
        o.order_date AS created_at, 
        o.customer_name,
        o.phone,
        o.address,
        o.payment_method
    FROM orders o
    WHERE o.id = $order_id
";

$result = $conn->query($sql);

if (!$result) {
    die('SQL Error: ' . $conn->error);
}

$order = $result->fetch_assoc();

if (!$order) {
    die("Order not found!");
}

// Get ordered items
$items = $conn->query("
    SELECT oi.*, p.name AS product_name 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order #<?= $order['id'] ?> Details | Grocify Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>Order #<?= $order['id'] ?> Details</h2>
    <p><strong>Customer Name:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
<p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
<p><strong>Address:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
<p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
<p><strong>Date:</strong> <?= $order['created_at'] ?></p>
<p><strong>Total:</strong> Rs.<?= number_format($order['total'], 2) ?></p>

    <h3>Items Purchased</h3>
    <table class="cart-table">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
        <?php while ($item = $items->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td>Rs.<?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>Rs.<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <a href="orders.php" class="btn">Back to Orders</a>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
