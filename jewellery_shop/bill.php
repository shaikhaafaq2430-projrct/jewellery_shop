<?php
session_start();
include('includes/db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'] ?? 0;


$user = $conn->query("SELECT u_name FROM users WHERE user_id='$user_id'")->fetch_assoc();


$order = $conn->query("
    SELECT order_id, user_id, order_date, c_address
    FROM c_orders
    WHERE order_id = '$order_id' AND user_id = '$user_id'
    LIMIT 1
")->fetch_assoc();

if (!$order) {
    die("Invalid Order ID");
}


$items = $conn->query("
    SELECT 
        p.p_name,
        p.price,
        o.quantity AS qty
    FROM c_orders o
    JOIN products p ON p.product_id = o.product_id
    WHERE o.order_id = '$order_id' AND o.user_id = '$user_id'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Bill</title>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #F6F3E7;
        margin: 0;
        padding: 25px;
    }
    .bill-head {
        background: linear-gradient(90deg, #D4AF37, #F1D27D);
        color: #000;
        padding: 14px 0;
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        border-radius: 8px;
        margin-bottom: 25px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    }
    .container {
        max-width: 750px;
        margin: auto;
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        border: 2px solid #E3C77A;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    th {
        background: linear-gradient(90deg, #D4AF37, #F1D27D);
        padding: 12px;
    }
    td {
        border: 1px solid #E6D6A7;
        padding: 10px;
    }
    .total {
        background: #FFF9E2;
        font-weight: 700;
        text-align: right;
        color: #A67C00;
    }
    .btn, .dwn {
        padding: 10px 16px;
        background: #000;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        border: 2px solid #D4AF37;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s ease;
    }
    .dwn {
        margin-left: 400px;
    }
    .btn:hover, .dwn:hover {
        background: linear-gradient(90deg,#D4AF37,#F1C969);
        color: #000;
    }
</style>

</head>

<body>
<div class="container">

    <h2 class="bill-head">Shringar Jewellers</h2>

    <p><b>Name:</b> <?= htmlspecialchars($user['u_name']) ?></p>
    <p><b>Address:</b> <?= htmlspecialchars($order['c_address']) ?></p>
    <p><b>Date:</b> <?= htmlspecialchars($order['order_date']) ?></p>

    <h3>Your order has been placed successfully!</h3>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $i = 1;
        $subtotal = 0;

        while ($row = $items->fetch_assoc()) {
            $total = $row['qty'] * $row['price'];
            $subtotal += $total;

            echo "
                <tr>
                    <td>$i</td>
                    <td>".htmlspecialchars($row['p_name'])."</td>
                    <td>{$row['qty']}</td>
                    <td>₹{$row['price']}</td>
                    <td>₹".number_format($total, 2)."</td>
                </tr>
            ";
            $i++;
        }

        $tax = $subtotal * 0.12;
        $grand = $subtotal + $tax;
        ?>
        </tbody>

        <tfoot>
            <tr>
                <td colspan='4' class='total'>Subtotal</td>
                <td>₹<?= number_format($subtotal, 2) ?></td>
            </tr>
            <tr>
                <td colspan='4' class='total'>Tax (12%)</td>
                <td>₹<?= number_format($tax, 2) ?></td>
            </tr>
            <tr>
                <td colspan='4' class='total'>Grand Total</td>
                <td><b>₹<?= number_format($grand, 2) ?></b></td>
            </tr>
        </tfoot>
    </table>

    <br>
    <a href="index.php" class="btn">Go Back to Home</a>
    <a class="dwn" href="download_bill.php?order_id=<?= $order_id ?>">Download Bill</a>

</div>
</body>
</html>
