<?php
include('../includes/config.php');
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

    $totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='user'"))['total'];
    $totalProducts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"))['total'];
    $totalOrders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | QuickMart</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>
    <header class="admin-header">
        <div class="admin-logo">QuickMart Admin Panel</div>
        <nav class="admin-nav">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="manage_pro.php">Manage Products</a>
            <a href="orders.php">Manage Orders</a>
            <a href="<?php echo BASE_URL; ?>user/logout.php">Logout</a>
        </nav>
    </header>

    <div class="admin-dashboard">
        <h1>Welcome, <?php echo $_SESSION['admin']; ?> 👋</h1>
        <div class="admin-cards">
            <div class="card">
                <h2>Total Users</h2>
                <p><?php echo $totalUsers; ?></p>
            </div>
            <div class="card">
                <h2>Total Products</h2>
                <p><?php echo $totalProducts; ?></p>
            </div>
            <div class="card">
                <h2>Total Orders</h2>
                <p><?php echo $totalOrders; ?></p>
            </div>
        </div>
    </div>
</body>
</html>
