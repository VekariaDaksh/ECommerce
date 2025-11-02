<?php
session_start();
include('includes/config.php');

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if(isset($_GET['action']) && $_GET['action'] == "add") {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($result);

    if($product) {
        if(isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = array(
                "name" => $product['name'],
                "price" => $product['price'],
                "image" => $product['image'],
                "quantity" => 1
            );
        }
    }
    header("Location: cart.php");
    exit;
}

if(isset($_GET['action']) && $_GET['action'] == "remove") {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

if(isset($_GET['action']) && $_GET['action'] == "clear") {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart | QuickMart</title>
  <link rel="stylesheet" href="user/dash.css">
  <style>
    body {
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      min-height: 100vh;
      padding-bottom: 80px;
    }

    .cart-container {
      width: 90%;
      margin: 100px auto;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 15px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background: #667eea;
      color: #fff;
    }

    img {
      width: 80px;
      height: 80px;
      border-radius: 10px;
      object-fit: cover;
    }

    .remove-btn {
      background: #e53e3e;
      color: #fff;
      border: none;
      padding: 8px 12px;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
    }

    .remove-btn:hover {
      background: #c53030;
    }

    .clear-btn {
      background: #ff6b6b;
      color: #fff;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
    }

    .checkout-btn {
      background: #667eea;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      float: right;
    }

    .total {
      text-align: right;
      margin-top: 20px;
      font-size: 20px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <?php include('includes/header.php'); ?>

  <div class="cart-container">
    <h2>Your Shopping Cart</h2>

    <?php if(!empty($_SESSION['cart'])) { ?>
      <table>
        <tr>
          <th>Product</th>
          <th>Image</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>Action</th>
        </tr>

        <?php
          $grand_total = 0;
          foreach($_SESSION['cart'] as $id => $item):
            $total = $item['price'] * $item['quantity'];
            $grand_total += $total;
        ?>
        <tr>
          <td><?php echo htmlspecialchars($item['name']); ?></td>
          <td><img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt=""></td>
          <td>₹<?php echo number_format($item['price'], 2); ?></td>
          <td><?php echo $item['quantity']; ?></td>
          <td>₹<?php echo number_format($total, 2); ?></td>
          <td><a href="cart.php?action=remove&id=<?php echo $id; ?>" class="remove-btn">Remove</a></td>
        </tr>
        <?php endforeach; ?>
      </table>

      <div class="total">
        Grand Total: ₹<?php echo number_format($grand_total, 2); ?>
      </div>

      <div style="margin-top: 20px;">
        <a href="cart.php?action=clear" class="clear-btn">Clear Cart</a>
        <a href="<?php echo BASE_URL; ?>checkout.php" class="checkout-btn">Proceed to Checkout</a>
      </div>

    <?php } else { ?>
      <p>Your cart is empty.</p>
    <?php } ?>
  </div>

  <?php include('includes/footer.php'); ?>
</body>
</html>
