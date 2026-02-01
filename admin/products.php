<?php
session_start();
include '../includes/db.php';

// Only allow admin access
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products | Grocify Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f7;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #00897b;
            margin-bottom: 10px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: left;
        }

        th {
            background-color: #00897b;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .actions a {
            margin-right: 10px;
        }

        /* Unified button styles */
        .btn {
            display: inline-block;
            background: #00897b;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: #00695c;
        }

        .btn-danger {
            background: #c62828;
        }

        .btn-danger:hover {
            background: #b71c1c;
        }

        .btn-secondary {
            background:  #00897b;
        }

        .btn-secondary:hover {
            background: #00695c;
        }

        .no-products {
            text-align: center;
            color: #555;
            font-style: italic;
        }


    </style>
</head>
<body>



<div class="container">
    <div class="top-bar">
        <h2>Manage Products</h2>
        <div>
            <a href="add_product.php" class="btn">+ Add New Product</a>
            <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <p style="color: green; font-weight: bold;"><?= htmlspecialchars($_GET['msg']); ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price </th>
            <th>Description</th>
            <th>Stock</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= number_format($row['price'], 2) ?></td>
                    <td><?= htmlspecialchars(substr($row['description'], 0, 40)) ?>...</td>
                    <td><?= isset($row['stock']) ? $row['stock'] : 'N/A' ?></td>
                    <td>
                        <?php if (!empty($row['image'])): ?>
                            <img src="../assets/images/<?= htmlspecialchars($row['image']) ?>" alt="Product" width="60" height="60" style="object-fit:cover; border-radius:5px;">
                        <?php else: ?>
                            <span>No Image</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
                        <a href="delete_product.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this product?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" class="no-products">No products found.</td></tr>
        <?php endif; ?>
    </table>

    
</div>
</body>
</html>
