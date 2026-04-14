<?php include('includes/db_connect.php'); ?>
<?php include('includes/header.php'); ?>

<h2 class="sub-head">:- Jewels made with love❤️, just for you🥰 </h2>

<div class="product-container">
<?php
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");

if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {

        echo "<div class='product'>";
        echo "<img src='upload/".$row['image']."' alt='".htmlspecialchars($row['p_name'])."'>";
        echo "<h3>".htmlspecialchars($row['p_name'])."</h3>";
        echo "<p>₹".number_format($row['price'],2)."</p>";

       
        if ($row['stock'] > 0) {
            
            echo "<a class='btn' href='product_details.php?id=".$row['product_id']."'>View Details</a>";
            echo "<a class='btn outline' href='add_to_cart.php?id=".$row['product_id']."'>Add to Cart</a>";
        } else {
           
            echo "<span clss='badge-out'>Not Available</span>";
        }

        echo "</div>";
    }
} else {
    echo "<p>No products found.</p>";
}
?>
</div>

<?php include('includes/footer.php'); ?>
