<?php
include '../includes/db.php';


if (isset($_GET['id'])) {
    $order_id = (int) $_GET['id'];

    // First delete related order_items
    $conn->query("DELETE FROM order_items WHERE order_id = $order_id");

    // Then delete the main order
    $result = $conn->query("DELETE FROM orders WHERE id = $order_id");

    if ($result) {
        header("Location: orders.php?msg=Order+deleted+successfully");
        exit();
    } else {
        die("Error deleting order: " . $conn->error);
    }
} else {
    header("Location: orders.php");
    exit();
}
?>
