<?php
include('includes/db_connect.php');
session_start();
if(!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}
include('includes/header.php');
?>

<h2>Admin Dashboard</h2>
<table border="1" class="admin-table">
<tr><th>ID</th><th>Product Name</th><th>Price</th><th>Image</th><th>Stock</th><th>Actions</th></tr>
<?php
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");
while($row = mysqli_fetch_assoc($result)) {
    echo '<tr>';
    echo '<td>'.$row['product_id'].'</td>';
    echo '<td>'.htmlspecialchars($row['p_name']).'</td>';
    echo '<td>₹'.number_format($row['price'],2).'</td>';
    echo '<td><img src="upload/'.$row['image'].'" alt="" style="height:50px;"></td>';
    echo '<td>'.($row['stock']).'</td>';
    echo '<td><a class="btn"href="edit_product.php?id='.$row['product_id'].'">Edit</a>  <a class="btn" href="delete_product.php?id='.$row['product_id'].'" onclick="return confirm(\'Are you sure?\')">Delete</a></td>';
    echo '</tr>';
}
?>
</table>

<?php include('includes/footer.php'); ?>
