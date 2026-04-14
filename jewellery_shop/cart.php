<?php
session_start();
include('includes/db_connect.php');
include('includes/header.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];


if (isset($_POST['update_cart'])) {

    $user_id = $_SESSION['user_id'];
    $c = mysqli_query($conn, "SELECT cart_id FROM cart WHERE user_id=$user_id LIMIT 1");
    $cart = mysqli_fetch_assoc($c);
    $cart_id = $cart['cart_id'];

    foreach ($_POST['qty'] as $pid => $q) {
        $pid = (int)$pid;
        $q = (int)$q;

        if ($q <= 0) {
            unset($_SESSION['cart'][$pid]);
            mysqli_query($conn, "DELETE FROM cart_items WHERE cart_id=$cart_id AND product_id=$pid");
        } else {
            $_SESSION['cart'][$pid] = $q;
            mysqli_query($conn, "UPDATE cart_items SET quantity=$q WHERE cart_id=$cart_id AND product_id=$pid");
        }
    }

    $_SESSION['flash'] = "Cart updated successfully!";
    header("Location: cart.php");
    exit;
}


if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];

    $user_id = $_SESSION['user_id'];
    $c = mysqli_query($conn, "SELECT cart_id FROM cart WHERE user_id=$user_id LIMIT 1");
    $cart = mysqli_fetch_assoc($c);
    $cart_id = $cart['cart_id'];

    unset($_SESSION['cart'][$remove_id]);

    mysqli_query($conn, "DELETE FROM cart_items WHERE cart_id=$cart_id AND product_id=$remove_id");

    header("Location: cart.php");
    exit;
}



if (isset($_POST['place_order']) && !empty($cart)) {

    $address = trim($_POST['address']);
    if ($address == "") {
        $_SESSION['flash'] = "Please enter your address.";
        header("Location: cart.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];

    
    $c = mysqli_query($conn, "SELECT cart_id FROM cart WHERE user_id=$user_id LIMIT 1");
    $cartRow = mysqli_fetch_assoc($c);
    $cart_id = $cartRow['cart_id'];

    
    mysqli_query($conn, "DELETE FROM cart_items WHERE cart_id=$cart_id");

    $last_order_id = 0;

    foreach ($cart as $pid => $q) {

        $stmt = $conn->prepare("SELECT price, stock FROM products WHERE product_id=?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {

            if ($row['stock'] <= 0) continue;

            $price = $row['price'];
            $total_price = $price * $q;

            
            $stmt2 = $conn->prepare("INSERT INTO c_orders 
                (user_id, product_id, quantity, total_price, order_date, c_address)
                VALUES (?,?,?,?,NOW(),?)");

            $stmt2->bind_param("iiids", $user_id, $pid, $q, $total_price, $address);
            $stmt2->execute();

            
            $last_order_id = $stmt2->insert_id;

            
            $stmt3 = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id=?");
            $stmt3->bind_param("ii", $q, $pid);
            $stmt3->execute();
        }
    }

    $_SESSION['cart'] = [];

    
    header("Location: bill.php?order_id=" . $last_order_id);
    exit;
}

?>

<main class="cart-main">
    <div class="cart-container">
        <h2>Your Cart</h2>

        <?php if(isset($_SESSION['flash'])): ?>
            <p class="flash-msg"><?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></p>
        <?php endif; ?>

        <?php if(empty($cart)): ?>
            <p>Your cart is empty.</p>
        <?php else: ?>
            <form method="post">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $grand_total = 0;
                    foreach ($cart as $pid => $q) {
                        $res = mysqli_query($conn, "SELECT p_name, price, image FROM products WHERE product_id=$pid");
                        if($row = mysqli_fetch_assoc($res)){
                            $line_total = $row['price'] * $q;
                            $grand_total += $line_total;
                    ?>
                        <tr>
                            <td>
                                <div class="cart-prod">
                                    <img src="upload/<?= $row['image'] ?>">
                                    <span><?= $row['p_name'] ?></span>
                                </div>
                            </td>
                            <td>₹<?= number_format($row['price'],2) ?></td>
                            <td><input type="number" name="qty[<?= $pid ?>]" value="<?= $q ?>" min="1" class="qty-input"></td>
                            <td>₹<?= number_format($line_total,2) ?></td>
                            <td><a href="cart.php?remove=<?= $pid ?>" class="small-btn">Remove</a></td>
                        </tr>
                    <?php }} ?>
                    </tbody>
                </table>

                <?php
                $tax = $grand_total * 0.12;
                $final_total = $grand_total + $tax;
                ?>

                <div class="cart-summary">
                    <p>Subtotal: <b>₹<?= number_format($grand_total,2) ?></b></p>
                    <p>Tax (12%): <b>₹<?= number_format($tax,2) ?></b></p>
                    <p>Grand Total: <b>₹<?= number_format($final_total,2) ?></b></p>
                    <button type="submit" name="update_cart" class="btn">Update Cart</button>
                </div>

                <div class="cart-address">
                    <label><b>Delivery Address:</b></label>
                    <textarea name="address" rows="3" placeholder="Enter your full address"></textarea>
                </div>

                <div class="cart-actions">
                    <button type="submit" name="place_order" class="btn">Place Order</button>
                    <a href="index.php" class="btn back-btn">Continue Shopping</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php include('includes/footer.php'); ?>
