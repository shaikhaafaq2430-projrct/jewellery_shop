<?php
session_start();
include('includes/db_connect.php');

if(!isset($_SESSION['user_id'])){
    die("Access denied");
}

if(!isset($_GET['order_id'])){
    die("Invalid request");
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];


$user = $conn->query("SELECT u_name FROM users WHERE user_id='$user_id'")->fetch_assoc();


$order = $conn->query("SELECT * FROM c_orders WHERE order_id='$order_id' AND user_id='$user_id'")->fetch_assoc();
if(!$order){ die("Invalid Order"); }


$product = $conn->query("SELECT p_name, price FROM products WHERE product_id='{$order['product_id']}'")->fetch_assoc();

$qty = $order['quantity'];
$price = $product['price'];
$subtotal = $qty * $price;
$tax = $subtotal * 0.12;     
$grand = $subtotal + $tax;

$address = $order['c_address'];


$filename = "Bill-" . $order_id . ".html";


header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"$filename\"");
?>

<!DOCTYPE html>
<html>
<head>
<title>Bill</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f9f6ef;
    padding: 20px;
}
.box {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 20px;
    border: 2px solid #D4AF37;
    border-radius: 10px;
}
h2 {
    text-align: center;
    color: #B68A1F;
    margin-bottom: 20px;
}
.info p {
    margin: 6px 0;
    font-size: 15px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th {
    background: #D4AF37;
    color: #000;
    padding: 10px;
}
td {
    padding: 10px;
    border-bottom: 1px solid #e4d9b3;
}
.total-row td {
    background: #FFF8D1;
    font-weight: 700;
    color: #7A5C00;
}
.footer {
    text-align: center;
    margin-top: 25px;
    font-weight: bold;
    color: #A67C00;
}
</style>
</head>
<body>

<div class="box">
    <h2>Shringar Jewellers</h2>

    <div class="info">
        <p><b>Name:</b> <?= $user['u_name'] ?></p>
        <p><b>Address:</b> <?= $address ?></p>
        <p><b>Date:</b> <?= $order['order_date'] ?></p>
    </div>

    <table>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Subtotal</th>
            <th>Tax (12%)</th>
            <th>Total</th>
        </tr>

        <tr>
            <td>1</td>
            <td><?= $product['p_name'] ?></td>
            <td><?= $qty ?></td>
            <td>₹<?= $price ?></td>
            <td>₹<?= $subtotal ?></td>
            <td>₹<?= $tax ?></td>
            <td>₹<?= $grand ?></td>
        </tr>

        <tr class="total-row">
            <td colspan="6" align="right">Grand Total</td>
            <td>₹<?= $grand ?></td>
        </tr>
    </table>

    <p class="footer">✨ Thank You For Shopping With Us ✨</p>
</div>

</body>
</html>
