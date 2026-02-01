<?php
session_start();
include 'includes/db.php';

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = "";

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['product_id'];
    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    $quantity = max(1, (int)$_POST['product_quantity']);
    $stock = (int)$_POST['product_stock'];

    // Prevent adding more than stock
    if ($quantity > $stock) {
        $message = "❌ You cannot add more than available stock for {$name}.";
    } else {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] = min($_SESSION['cart'][$id]['quantity'] + $quantity, $stock);
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity
            ];
        }
        $message = "✅ {$quantity} × {$name} added to your cart!";
    }
}

// Handle search
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $query = "SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
} else {
    $query = "SELECT * FROM products ORDER BY id DESC";
}
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Grocify | Online Grocery Store</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h2>Welcome to Grocify 🛒</h2>
    <p>Find the freshest groceries and everyday essentials at your fingertips!</p>

    <!-- Success/Error Message -->
    <?php if ($message): ?>
        <p style="color: green; font-weight: bold; text-align:center;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- Search Bar -->
    <form method="GET" action="index.php" style="margin-top: 20px; text-align:center;">
        <input type="text" name="search" placeholder="Search groceries..." value="<?= htmlspecialchars($search) ?>" style="width:60%; padding:10px; border-radius:5px; border:1px solid #ccc;">
        <button type="submit">Search</button>
    </form>

    <!-- Product Listing -->
    <div class="product-grid" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 30px;">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card" style="background:#fff; border-radius:10px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.1); width:250px; text-align:center;">
                    <img src="assets/images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" style="width:100%; height:180px; object-fit:cover; border-radius:8px;">
                    <h3><?= htmlspecialchars($row['name']) ?></h3>
                    <p><?= htmlspecialchars(substr($row['description'], 0, 60)) ?>...</p>
                    <p><strong>Rs.<?= number_format($row['price'], 2) ?></strong></p>
                    <p>In stock: <strong><?= $row['stock'] ?></strong></p>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form method="POST" action="index.php" style="margin-top:10px;">
                            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="product_name" value="<?= htmlspecialchars($row['name']) ?>">
                            <input type="hidden" name="product_price" value="<?= $row['price'] ?>">
                            <input type="hidden" name="product_stock" value="<?= $row['stock'] ?>">

                            <label style="display:block; margin-bottom:5px;">Quantity:</label>
                            <input 
                                type="number" 
                                name="product_quantity" 
                                value="1" 
                                min="1" 
                                max="<?= $row['stock'] ?>" 
                                style="width:60px; text-align:center; margin-bottom:10px;"
                            >
                            <button type="submit" name="add_to_cart">Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <p><a href="login.php">Login to add to cart</a></p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No products found matching your search.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
