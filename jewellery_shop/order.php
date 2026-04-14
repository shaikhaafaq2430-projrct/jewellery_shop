<?php

session_start();
include('includes/db_connect.php'); 


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $address = mysqli_real_escape_string($conn,$_POST['address']);

    $stmt = $conn->prepare("SELECT price,stock FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $product = $result->fetch_assoc();
        $price = $product['price'];
        $total_price = $price * $quantity;
            

        if ($product['stock'] < $quantity) {
            echo "<script>
                alert('❌ Sorry! Only {$product['stock']} items left in stock or product is out of stock.');
                window.history.back();
            </script>";
            exit;
        }
        $address = mysqli_real_escape_string($conn,$_POST['address']);
        // 👇 Order insert karna
        $stmt = $conn->prepare("INSERT INTO c_orders (user_id, product_id, quantity, total_price, order_date,  c_address) VALUES (?, ?, ?, ?, NOW(), ?)");
        $stmt->bind_param("iiids", $user_id, $product_id, $quantity, $total_price, $address);

        if ($stmt->execute()) {
            // 👇 Ab order_id lo
            $order_id = $conn->insert_id;

            $conn->query("UPDATE products SET stock = stock - {$quantity} WHERE product_id = {$product_id}");
            
            echo "<script>
            alert('Order placed successfully!');
                window.location.href='bill.php?order_id={$order_id}';
            </script>";
           
            
        } else {
            echo "<script>
                alert('Error placing order. Please try again.');
                window.history.back();
            </script>";
        }
        

    } else {
        echo "<script>alert('Product not found!'); window.history.back();</script>";
    }
}