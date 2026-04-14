<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Online Jewellery Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="nav">
       <a href="index.php" class="brand">Shringar Jewellers</a>
        <nav>

        <?php if (isset($_SESSION['admin'])): ?>
            <a href="add_product.php">Add New Product</a> 
            <a href="order_form.php">Order details</a>
            <a href="logout.php">Logout</a>

        <?php elseif (isset($_SESSION['user_id'])): ?>

<a href="index.php">Home</a>
<span>Hello, <?= isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : '' ?></span>
<a href="cart.php">Cart</a>
<a href="logout.php">Logout</a>



<?php else: ?>

<a href="index.php">Home</a>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<a href="admin_login.php">Admin</a>

<?php endif; ?>
        </nav>
    </div>
</header>
<main>
