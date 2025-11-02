<?php
include('../includes/config.php');
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    $image = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];
    $target_dir = "../images/" . basename($image);

    if (move_uploaded_file($temp_name, $target_dir)) {
        $query = "INSERT INTO products (name, price, description, image) 
                  VALUES ('$name', '$price', '$desc', '$image')";
        mysqli_query($conn, $query);
        header("Location: manage-products.php");
        exit;
    } else {
        $error = "Error uploading image!";
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    $res = mysqli_query($conn, "SELECT image FROM products WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    $image_path = "../images/" . $row['image'];
    if (file_exists($image_path)) {
        unlink($image_path);
    }

    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: manage-products.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Products | QuickMart Admin</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>
<header class="admin-header">
    <div class="admin-logo">QuickMart Admin Panel</div>
    <nav class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage-products.php" class="active">Manage Products</a>
        <a href="orders.php">Manage Orders</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="admin-dashboard">
    <h1>Manage Products</h1>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" enctype="multipart/form-data" class="add-form">
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit" name="add_product">Add Product</button>
    </form>

    <table class="product-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price (₹)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><img src="../images/<?php echo htmlspecialchars($row['image']); ?>" width="60" height="60" style="border-radius:6px;"></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td><?php echo number_format($row['price'], 2); ?></td>
                <td>
                    <a href="edit-product.php?id=<?php echo $row['id']; ?>">Edit</a> |
                    <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
