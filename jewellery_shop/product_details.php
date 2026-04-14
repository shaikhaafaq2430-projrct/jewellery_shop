<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM products WHERE product_id=$id");
    if ($res && $row = mysqli_fetch_assoc($res)) {
        if(isset($_POST['save_address'])){
            $address = $_POST['address'];
            $conn->query("UPDATE c_orders SET address='$address' WHERE order_id='$order_id'");
            $order['address'] = $address;
        }
?>

<div class="product-detail">
    <div class="image">
        <img src="upload/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['p_name']); ?>">
    </div>
    <div class="info">
        <h2><?php echo htmlspecialchars($row['p_name']); ?></h2>
        <p><?php echo htmlspecialchars($row['description']); ?></p>
        <p>₹<?php echo htmlspecialchars($row['price']); ?></p>

        


        <form method="post" action="order.php">
            <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
            
            <label>Quantity:</label>
            <input type="number" name="quantity" value="1" min="1">
            
            <textarea name="address" rows="3" required placeholder="Enter your full address"></textarea><br>
            
            <button type="submit"  class="btn" name="place_order">Place Order</button>
        </form>
    </div>
</div>

<?php
    } else {
        echo "<p>Invalid product.</p>";
    }
} else {
    echo "<p>Product not found.</p>";
}

include 'includes/footer.php';
?>