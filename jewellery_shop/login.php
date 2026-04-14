<?php
session_start();
include('includes/db_connect.php');

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate user
    $query = $conn->prepare("SELECT user_id, u_name, password FROM users WHERE email=? LIMIT 1");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($row = $result->fetch_assoc()) {

        // PASSWORD CHECK (Your DB stores plain password)
        if ($password === $row['password']) {

            // SET SESSION
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['user'] = $row['u_name'];

            $user_id = $row['user_id'];

            // ------------ CART HANDLING AFTER LOGIN ---------------
            
            // Check if cart exists
            $check_cart = mysqli_query($conn, "SELECT cart_id FROM cart WHERE user_id=$user_id LIMIT 1");

            if (mysqli_num_rows($check_cart) == 0) {
                mysqli_query($conn, "INSERT INTO cart (user_id) VALUES ($user_id)");
                $cart_id = mysqli_insert_id($conn);
            } else {
                $row_cart = mysqli_fetch_assoc($check_cart);
                $cart_id = $row_cart['cart_id'];
            }

            // Load cart items into SESSION
            $_SESSION['cart'] = [];

            $items = mysqli_query($conn, "SELECT product_id, quantity FROM cart_items WHERE cart_id=$cart_id");

            while ($item = mysqli_fetch_assoc($items)) {
                $_SESSION['cart'][$item['product_id']] = $item['quantity'];
            }

            // Redirect to home
            header("Location: index.php");
            exit;

        } else {
            $error = "Wrong Password!";
        }

    } else {
        $error = "Email Not Registered!";
    }
}
?>

<?php include('includes/header.php'); ?>

<div class="form-container">
    <h2>User Login</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" class="btn" name="login">Login</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
