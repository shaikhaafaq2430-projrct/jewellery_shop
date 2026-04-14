<?php
include('includes/db_connect.php');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: admin_login.php'); exit; }

if(!isset($_GET['id'])) { header('Location: admin_dashboard.php'); exit; }
$id = (int)$_GET['id'];

if(isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $stock = $_POST['stock'];

    $imgName = $_POST['old_image'];
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imgName = time().'_'.basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], 'upload/'.$imgName);
    }

    mysqli_query($conn, "UPDATE products SET p_name='$name', description='$desc', price=$price, image='$imgName', stock='$stock' WHERE product_id=$id");
    header('Location: admin_dashboard.php');
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM products WHERE product_id=$id LIMIT 1");
$row = mysqli_fetch_assoc($res);
include('includes/header.php');
?>

<div class="form-container">
    <h2>Edit Product</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['p_name']); ?>" required>
        <textarea name="description"><?php echo htmlspecialchars($row['description']); ?></textarea>
        <input type="number" step="0.01" name="price" value="<?php echo (float)$row['price']; ?>" required>
        <input type="number" name="stock" value="<?php echo (int)$row['stock']; ?>" required>
        <input type="file" name="image" accept="image/*">
        <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($row['image']); ?>">
        <button type="submit" class="btn" name="update">Update Product</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
