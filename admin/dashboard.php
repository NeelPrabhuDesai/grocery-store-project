<?php
session_start();
include '../includes/db.php';

// Only allow admin access
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Count totals
$product_count = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$order_count = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Grocify</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-summary {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 20px;
            width: 260px;
            text-align: center;
        }
        .card h3 {
            color: #00897b;
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            background: #00897b; /* Grocify green */
            color: #fff;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: #00695c;
        }
        .btn-logout {
            background: #c62828;
            margin-top: 20px;
        }
        .btn-logout:hover {
            background: #b71c1c;
        }
    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>Admin Dashboard</h1>

    <div class="admin-summary">
        <div class="card">
            <h3>Products</h3>
            <p><?= $product_count ?></p>
            <a href="add_product.php" class="btn">Add Product</a><br>
            <a href="products.php" class="btn">View Products</a>
        </div>

        <div class="card">
            <h3>Orders</h3>
            <p><?= $order_count ?></p>
            <a href="orders.php" class="btn">View Orders</a>
        </div>

        
    </div>

    <a href="../logout.php" class="btn btn-logout">Logout</a>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
