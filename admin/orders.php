<?php
include('../includes/config.php');
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$query = "SELECT o.id, o.user_id, o.total_price, o.order_date, u.name AS user_name 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          ORDER BY o.id DESC";
$orders = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Orders | QuickMart Admin</title>
<link rel="stylesheet" href="admin.css">
<style>
.admin-dashboard {
    width: 90%;
    margin: 30px auto;
}

.order-box {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    padding: 15px 20px;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
}

.order-header:hover {
    background: #f7f7f7;
}

.order-details {
    display: none;
    margin-top: 10px;
    border-top: 1px solid #ddd;
    padding-top: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    text-align: left;
    padding: 8px;
    border-bottom: 1px solid #eee;
}

table th {
    background-color: #f2f2f2;
}

button.toggle-btn {
    background: linear-gradient(90deg, #667db6, #0082c8);
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 5px;
    cursor: pointer;
}

button.toggle-btn:hover {
    opacity: 0.9;
}
</style>
</head>
<body>
<header class="admin-header">
    <div class="admin-logo">QuickMart Admin Panel</div>
    <nav class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_pro.php">Products</a>
        <a href="orders.php" class="active">Orders</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="admin-dashboard">
    <h1>Manage Orders</h1>

    <?php while ($order = mysqli_fetch_assoc($orders)) { 
        $order_id = $order['id'];

        $itemsQuery = "SELECT product_name, price, quantity FROM order_items WHERE order_id = $order_id";
        $items = mysqli_query($conn, $itemsQuery);
    ?>
    <div class="order-box">
        <div class="order-header" onclick="toggleDetails(<?php echo $order_id; ?>)">
            <div>
                <strong>Order #<?php echo $order['id']; ?></strong> - 
                <?php echo htmlspecialchars($order['user_name']); ?>
            </div>
            <div>
                ₹<?php echo number_format($order['total_price'], 2); ?> | 
                <?php echo $order['order_date']; ?>
                <button class="toggle-btn">View</button>
            </div>
        </div>

        <div id="details-<?php echo $order_id; ?>" class="order-details">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price (₹)</th>
                        <th>Qty</th>
                        <th>Subtotal (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($items)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td><?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php } ?>
</div>

<script>
function toggleDetails(id) {
    const details = document.getElementById('details-' + id);
    details.style.display = (details.style.display === 'block') ? 'none' : 'block';
}
</script>
</body>
</html>
