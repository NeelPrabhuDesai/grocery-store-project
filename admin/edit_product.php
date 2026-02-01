<?php
session_start();
include '../includes/db.php';

// Restrict access to admin only
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get product ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch product
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

if (!$product) {
    die("Product not found!");
}

// Handle update
if (isset($_POST['update_product'])) {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $stock = (int)$_POST['stock'];

    // Handle image update (optional)
    $image = $product['image'];
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/";
        $new_image = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $new_image;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $new_image; // replace old image
        }
    }

    // Update query
$stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=? WHERE id=?");

$stmt->bind_param("ssdisi", $name, $description, $price, $stock, $image, $id);

    if ($stmt->execute()) {
        $success = "✅ Product updated successfully!";
        // Refresh product details
        $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
    } else {
        $error = "❌ Failed to update product. Try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product | Grocify Admin</title>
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
        input, textarea {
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
        button:hover { background: #00695c; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        img { width: 150px; border-radius: 10px; margin-top: 10px; }
    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>Edit Product</h2>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <label>Product Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

        <label>Description:</label>
        <textarea name="description" rows="4" required><?= htmlspecialchars($product['description']) ?></textarea>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

        <label>Stock Quantity:</label>
        <input type="number" name="stock" value="<?= htmlspecialchars($product['stock']) ?>" min="0" required>

        <label>Product Image:</label>
        <?php if (!empty($product['image'])): ?>
            <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>" alt="Product Image">
        <?php endif; ?>
        <input type="file" name="image" accept="image/*">

        <button type="submit" name="update_product">Update Product</button>
    </form>

    <a href="products.php" class="btn">← Back to Product List</a>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
