<?php
session_start();
include 'includes/db.php';

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['product_id'];
    $name = $_POST['product_name'];
    $price = $_POST['product_price'];

    // If product already in cart, increase quantity
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']++;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'quantity' => 1
        ];
    }

    header("Location: cart.php");
    exit();
}

// Remove item
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// Clear cart
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart | Grocify</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h2>Your Shopping Cart</h2>

    <?php if(empty($_SESSION['cart'])): ?>
        <p>Your cart is empty. <a href="index.php">Continue shopping</a></p>
    <?php else: ?>
        <table class="cart-table">
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
            <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>Rs.<?= number_format($item['price'], 2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>Rs.<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    <td><a href="cart.php?remove=<?= $id ?>">Remove</a></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h3>Total: Rs.<?= number_format($total, 2) ?></h3>

        <a class="btn" href="checkout.php">Proceed to Checkout</a>
        <a class="btn btn-clear" href="cart.php?clear=true">Clear Cart</a><br>
        <a class="btn" href="index.php" style="background-color: #CC0000; color: white;">⬅ Back to Home</a>`

        
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
