<?php
session_start();
include '../includes/db.php';

// Allow only admin access
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Delete product by ID
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $query = "DELETE FROM products WHERE id = $id";
    if ($conn->query($query)) {
        header("Location: products.php?msg=Product+deleted+successfully");
    } else {
        header("Location: products.php?msg=Error+deleting+product");
    }
    exit();
} else {
    header("Location: products.php?msg=Invalid+product+ID");
    exit();
}
?>
