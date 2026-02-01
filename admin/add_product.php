<?php
session_start();
include '../includes/db.php';

// Restrict access to admin only
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['create_product'])) {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $stock = isset($_POST['stock']) ? (int)$_POST['stock'] : 0;

    // Handle image upload
    $image = "default.jpg";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/";
        $image = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = "default.jpg"; // fallback
        }
    }

    // ✅ Updated query to include stock and category
    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, stock) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsi", $name, $description, $price, $image, $stock);

    if ($stmt->execute()) {
        $success = "✅ Product added successfully!";
    } else {
        $error = "❌ Error adding product. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product | Grocify Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        form {
            max-width: 500px;
            margin: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label { font-weight: bold; }
        input, textarea, select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: #00897b;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #00695c;
        }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>Add New Product</h2>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <label>Product Name:</label>
        <input type="text" name="name" required>

        <label>Description:</label>
        <textarea name="description" rows="4" required></textarea>

        <label>Price :</label>
        <input type="number" step="0.01" name="price" required>

        <label>Stock Quantity:</label>
        <input type="number" name="stock" min="0" required>

        <label>Product Image:</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" name="create_product">Add Product</button>
    </form>

    <a href="dashboard.php" class="btn">← Back to Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
