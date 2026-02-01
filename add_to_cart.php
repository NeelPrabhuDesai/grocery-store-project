<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (
    isset($_POST['product_id'], $_POST['product_name'], $_POST['product_price'], 
    $_POST['product_quantity'], $_POST['product_stock'])
) {
    $id = intval($_POST['product_id']);
    $name = $_POST['product_name'];
    $price = floatval($_POST['product_price']);
    $quantity = max(1, intval($_POST['product_quantity']));
    $stock = intval($_POST['product_stock']);

    // Prevent adding more than stock
    if ($quantity > $stock) {
        echo json_encode([
            'success' => false,
            'message' => "❌ Only $stock × $name available in stock."
        ]);
        exit;
    }

    // Add or update cart
    if (isset($_SESSION['cart'][$id])) {
        $newQty = $_SESSION['cart'][$id]['quantity'] + $quantity;

        if ($newQty > $stock) {
            echo json_encode([
                'success' => false,
                'message' => "❌ You can only have $stock × $name in your cart."
            ]);
            exit;
        }

        $_SESSION['cart'][$id]['quantity'] = $newQty;

    } else {
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity  // ✔ FIXED
        ];
    }

    echo json_encode([
        'success' => true,
        'message' => "✅ Added $quantity × $name to your cart!"
    ]);
    exit;
}

echo json_encode([
    'success' => false, 
    'message' => '❌ Invalid request.'
]);
exit;
?>
