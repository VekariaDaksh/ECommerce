<?php
session_start();
include('../includes/config.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | QuickMart</title>
  <link rel="stylesheet" href="dash.css">
</head>
<body>
  <?php include('../includes/header.php'); ?>

  <main style="padding: 100px 0 60px; text-align:center;">
    <h2>Welcome to 🛒 QuickMart, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
    <p>Glad to have you back! Choose an option from the menu above.</p>
  </main>

  <?php include('../includes/footer.php'); ?>
</body>
</html>
