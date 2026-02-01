<?php
session_start();
include '../includes/db.php';

// Restrict access to admin only
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all orders
$orders = $conn->query("
    SELECT o.id, o.total_amount AS total, o.order_date AS created_at,
           u.name AS customer_name, u.email AS customer_email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.order_date DESC
");

if (!$orders) {
    die('SQL Error: ' . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders | Grocify Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>All Orders</h2>

    <?php if ($orders->num_rows > 0): ?>
        <table class="cart-table">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Total (Rs.)</th>
                <th>Date</th>
                <th>Details</th>
            </tr>
            <?php while ($row = $orders->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td><?= htmlspecialchars($row['customer_email']) ?></td>
                    <td><?= number_format($row['total'], 2) ?></td>
                    <td><?= $row['created_at'] ?></td>
                   <td>
    <a href="order_details.php?id=<?= $row['id'] ?>">View</a> |
    <a href="delete_order.php?id=<?= $row['id'] ?>" 
       onclick="return confirm('Are you sure you want to delete this order?');">
       Delete
    </a>
</td>

                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>

    <a href="dashboard.php" class="btn">← Back to Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
