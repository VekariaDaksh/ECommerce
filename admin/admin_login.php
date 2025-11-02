<?php
session_start();
include('../includes/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin'] = $row['name'];
        $_SESSION['admin_id'] = $row['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid admin credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | QuickMart</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body >
    <div class="login-container">
        <h1 class="logo"> 🛒 QuickMart</h1><br>
        <h2>Admin Login</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <div class="input-group">
                <label for="">Email</label>
                <input type="email" name="email" placeholder="Admin Email" required><br>
            </div>
            <div class="input-group">
                <label for="">Password</label>
                <input type="password" name="password" placeholder="Password" required><br>
            </div>
            
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
