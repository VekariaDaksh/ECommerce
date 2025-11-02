<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<header class="main-header">
  <div class="container">
    <h1 class="logo">🛍️ QuickMart</h1>
    <nav>
      <ul>
        <li><a href="<?php echo BASE_URL; ?>user/dash.php">Home</a></li>
        <li><a href="<?php echo BASE_URL; ?>product.php">Products</a></li>
        <li><a href="<?php echo BASE_URL; ?>cart.php">Cart</a></li>
        <li><a href="<?php echo BASE_URL; ?>user/logout.php" class="logout-btn">Logout</a></li>
      </ul>
    </nav>
  </div>
</header>
