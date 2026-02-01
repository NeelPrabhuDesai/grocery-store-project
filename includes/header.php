<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="main-header">
    <div class="container header-content">
        <div class="logo">
            <a href="/grocify/index.php"><h1>🛒 Grocify</h1></a>
        </div>

        <nav class="nav-menu">
            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <!-- Admin Navigation -->
                <a href="/grocify/admin/dashboard.php">Home</a>
                <a href="/grocify/admin/products.php">Manage Products</a>
                <a href="/grocify/admin/orders.php">Orders</a>
                <a href="/grocify/logout.php" class="logout-btn">Logout</a>
            <?php elseif(isset($_SESSION['user_id'])): ?>
                <!-- Normal User Navigation -->
                <a href="/grocify/index.php">Home</a>
                <a href="/grocify/cart.php">Cart</a>
                <a href="/grocify/logout.php" class="logout-btn">Logout</a>
            <?php else: ?>
                <!-- Guest Navigation -->
                <a href="/grocify/index.php">Home</a>
                <a href="/grocify/login.php">Login</a>
                <a href="/grocify/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<hr>
