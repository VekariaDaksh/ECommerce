<?php
session_start();
include('includes/config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: user/login.php");
    exit;
}

if(empty($_SESSION['cart'])){
    header("Location: cart.php");
    exit;
}

$success = false;

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user_id = $_SESSION['user_id'];

    $total = 0;
    foreach($_SESSION['cart'] as $item){
        $total += $item['price'] * $item['quantity'];
    }

    $query = "INSERT INTO orders (user_id, total_price, order_date)
              VALUES ('$user_id', '$total', NOW())";
    mysqli_query($conn, $query);

    $order_id = mysqli_insert_id($conn);

    foreach($_SESSION['cart'] as $item){
        $pname = mysqli_real_escape_string($conn, $item['name']);
        $price = $item['price'];
        $qty = $item['quantity'];

        mysqli_query($conn, "INSERT INTO order_items (order_id, product_name, price, quantity)
                         VALUES ('$order_id', '$pname', '$price', '$qty')");
    }

    unset($_SESSION['cart']);
    $success = true;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout | QuickMart</title>
  <link rel="stylesheet" href="user/dash.css">
  <style>
    body {
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      min-height: 100vh;
      padding-bottom: 80px;
    }

    .checkout-container {
      width: 90%;
      margin: 30px auto;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    h2 {
      color: #333;
      margin-bottom: 20px;
    }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }

    textarea {
      grid-column: span 2;
      resize: none;
    }

    .checkout-summary {
      grid-column: span 2;
      margin-top: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 10px;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }

    th {
      background: #667eea;
      color: #fff;
    }

    .total {
      text-align: right;
      margin-top: 20px;
      font-weight: bold;
    }

    button {
      background: #667eea;
      color: #fff;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      cursor: pointer;
      grid-column: span 2;
      transition: 0.3s;
    }

    button:hover {
      background: #5a67d8;
    }

    .success {
      background: #e6fffa;
      color: #2f855a;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
      text-align: center;
    }
  </style>
</head>
<body>
  <?php include('includes/header.php'); ?>

  <div class="checkout-container">
    <?php if($success){ ?>
      <div class="success">
        ✅ Your order has been placed successfully!  
        <br><br>
        <a href="products.php" style="color:#667eea;">Continue Shopping</a>
      </div>
    <?php } else { ?>
      <h2>Checkout</h2>
      <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="address" placeholder="Shipping Address" required></textarea>
        <input type="text" name="phone" placeholder="Phone Number" required>

        <div class="checkout-summary">
          <h3>Order Summary</h3>
          <table>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Total</th>
            </tr>
            <?php
              $grand_total = 0;
              foreach($_SESSION['cart'] as $item):
                $total = $item['price'] * $item['quantity'];
                $grand_total += $total;
            ?>
            <tr>
              <td><?php echo htmlspecialchars($item['name']); ?></td>
              <td>₹<?php echo number_format($item['price'], 2); ?></td>
              <td><?php echo $item['quantity']; ?></td>
              <td>₹<?php echo number_format($total, 2); ?></td>
            </tr>
            <?php endforeach; ?>
          </table>
          <div class="total">
            Grand Total: ₹<?php echo number_format($grand_total, 2); ?>
          </div>
        </div>

        <button type="submit">Place Order</button>
      </form>
    <?php } ?>
  </div>

  <?php include('includes/footer.php'); ?>
</body>
</html>
