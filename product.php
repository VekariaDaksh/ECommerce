<?php
session_start();
include('includes/config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: user/login.php");
    exit;
}
$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products | QuickMart</title>
  <link rel="stylesheet" href="user/dash.css">
  <style>
    body {
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      min-height: 100vh;
      padding-bottom: 80px;
    }

    .product-container {
      width: 90%;
      margin: 70px auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
    }

    .product-card {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      text-align: center;
      transition: 0.3s;
    }

    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 15px;
    }

    .product-card h3 {
      margin-bottom: 8px;
      color: #333;
    }

    .product-card p {
      font-size: 14px;
      color: #666;
      height: 40px;
      overflow: hidden;
    }

    .price {
      color: #667eea;
      font-size: 18px;
      font-weight: bold;
      margin: 10px 0;
    }

    .add-btn {
      background: #667eea;
      color: #fff;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
    }

    .add-btn:hover {
      background: #5a67d8;
    }
  </style>
</head>

<body>
  <?php include('includes/header.php'); ?>

  <div class="product-container">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <div class="product-card">
        <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p><?php echo htmlspecialchars($row['description']); ?></p>
        <div class="price">₹<?php echo number_format($row['price'], 2); ?></div>
        <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="add-btn">Add to Cart</a>
      </div>
    <?php } ?>
  </div>

  <?php include('includes/footer.php'); ?>
</body>
</html>
