<?php
session_start();
include('includes/db_connect.php');

// If user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Validate product ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Product ID");
}

$product_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];


$cart_q = mysqli_query($conn, "SELECT cart_id FROM cart WHERE user_id=$user_id LIMIT 1");
if (mysqli_num_rows($cart_q) == 0) {
    
    mysqli_query($conn, "INSERT INTO cart (user_id) VALUES ($user_id)");
    $cart_id = mysqli_insert_id($conn);
} else {
    $cart_row = mysqli_fetch_assoc($cart_q);
    $cart_id = $cart_row['cart_id'];
}


$item_q = mysqli_query($conn, "SELECT quantity FROM cart_items WHERE cart_id=$cart_id AND product_id=$product_id LIMIT 1");

if (mysqli_num_rows($item_q) > 0) {
    
    mysqli_query($conn, "UPDATE cart_items SET quantity = quantity + 1 WHERE cart_id=$cart_id AND product_id=$product_id");
} else {
    
    mysqli_query($conn, "INSERT INTO cart_items (cart_id, product_id, quantity) VALUES ($cart_id, $product_id, 1)");
}


$_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;

header("Location: cart.php");
exit;
?>
