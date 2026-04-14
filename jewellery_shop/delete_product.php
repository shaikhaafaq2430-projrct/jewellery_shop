<?php
include('includes/db_connect.php');
session_start();
if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];

        mysqli_query($conn, "DELETE FROM c_orders WHERE product_id=$id");

    
    $res = mysqli_query($conn, "SELECT image FROM products WHERE product_id=$id LIMIT 1");
    if($r = mysqli_fetch_assoc($res)) {
        $img = $r['image'];
        if(!empty($img) && file_exists('upload/'.$img)) {
            unlink('upload/'.$img);
        }
    }

    
    mysqli_query($conn, "DELETE FROM products WHERE product_id=$id");
}
header("Location: admin_dashboard.php");
exit;

?>
    