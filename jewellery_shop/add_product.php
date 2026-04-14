<?php
include('includes/db_connect.php');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: admin_login.php'); exit; }

if(isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $stock = $_POST['stock'];

    $imgName = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imgName = time().'_'.basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], 'upload/'.$imgName);
    }

    mysqli_query($conn, "INSERT INTO products (p_name,description,price,image,stock) VALUES ('$name','$desc',$price,'$imgName','$stock')");
    header('Location: admin_dashboard.php');
    exit;
    if ($stmt) {
        echo "<script>alert('Product added successfully!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error adding product!');</script>";
    }
}


include('includes/header.php');
?>
<div class="form-container">
    <h2>Add Product</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="file" name="image" accept="image/*">
        <input type="number" name="stock" placeholder="Stock Quantity" min="0" required>
        <button type="submit" class="btn" name="add">Add Product</button>
    </form>
</div>
<?php include('includes/footer.php'); ?>
