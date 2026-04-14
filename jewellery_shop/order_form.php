<?php
session_start();
include('includes/db_connect.php');

// ✅ Check admin login
if(!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

// ✅ Fetch all orders with user & product details
$query = "
  SELECT 
    o.order_id,
    u.u_name AS u_name,
    u.email,
    o.c_address,
    p.p_name AS p_name,
    o.quantity,
    p.price,
    o.total_price,
    o.order_date
  FROM c_orders o
  JOIN users u ON o.user_id = u.user_id
  JOIN products p ON o.product_id = p.product_id
  ORDER BY o.order_date DESC
";

$where = "1=1";

$where = "1=1";

if (!empty($_GET['search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND (users.u_name LIKE '%$s%' OR c_orders.c_address LIKE '%$s%')";
}



if (!empty($_GET['month'])) {
    $month = $_GET['month'];  // format: YYYY-MM
    $where .= " AND DATE_FORMAT(c_orders.order_date, '%Y-%m') = '$month'";
}

$query = "
    SELECT 
        c_orders.order_id,
        users.u_name AS u_name,
        users.email,
        products.p_name AS p_name,
        products.price AS price,
        c_orders.quantity,
        c_orders.total_price,
        c_orders.c_address,
        c_orders.order_date
    FROM c_orders
    JOIN users ON users.user_id = c_orders.user_id
    JOIN products ON products.product_id = c_orders.product_id
    WHERE $where
    ORDER BY c_orders.order_id DESC
";


$result = $conn->query($query);
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Orders</title>
  <style>
/* MAIN BODY */
body {
  font-family: 'Poppins', 'Segoe UI', sans-serif;
  background: #F5F3EB;    /* Soft premium cream */
  margin: 0;
  padding: 25px;
}
.order-head {
    background: linear-gradient(90deg, #D4AF37, #F1D27D); /* Gold gradient */
    color: #000;
    padding: 14px 0;
    margin: 0 auto 25px auto;
    text-align: center;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: 1px;
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
}
/* HEADING */
h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #B58820;         /* Premium gold */
  font-size: 26px;
  letter-spacing: 1px;
  text-shadow: 0 1px 2px rgba(0,0,0,0.2);
}

/* TABLE STYLE */
table {
  width: 100%;
  border-collapse: collapse;
  background: #ffffff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 5px 20px rgba(0,0,0,0.15);
  margin-top: 15px;
}

/* TABLE HEADER */
th {
  background: linear-gradient(90deg, #D4AF37, #F1D27D); /* Gold gradient */
  color: #000;
  padding: 14px;
  font-size: 15px;
  font-weight: 600;
  letter-spacing: 0.5px;
}

/* TABLE ROWS */
td {
  padding: 12px 14px;
  border-bottom: 1px solid #E8D9A8;
  background: #fff;
  font-size: 14px;
}

/* HOVER EFFECT */
tr:hover td {
  background: #FFF7D7;
  cursor: pointer;
  transition: 0.2s;
}

/* BUTTONS */
.btn {
  background: #000;
  color: white;
  padding: 7px 12px;
  border-radius: 6px;
  text-decoration: none;
  border: 2px solid #D4AF37;
  font-weight: bold;
  transition: 0.3s ease;
}

.btn:hover {
  background: #D4AF37;
  color: #000;
  box-shadow: 0 3px 10px rgba(212,175,55,0.5);
}

/* SEARCH BOX */
.srch {
  width: 260px;
  padding: 7px 12px;
  border: 2px solid #D4AF37;
  border-radius: 8px;
  outline: none;
  font-size: 14px;
  background: #FFFDF7;
  transition: 0.3s;
}
.hm{
    padding: 4px 8px;
    background: #000;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    border: 2px solid #D4AF37; /* Gold border */
    font-weight:500 ;
    cursor: pointer;
    transition: 0.3s ease;
}
.hm:hover {
  background: #D4AF37;
  color: #000;
  box-shadow: 0 3px 10px rgba(212,175,55,0.5);
}

/* SEARCH FOCUS EFFECT */
.srch:focus {
  border-color: #A67C00;
  box-shadow: 0 0 8px rgba(212,175,55,0.5);
}

</style>
</head>
<body>

<h2 class="order-head"> All Customer Orders</h2>


<form method="GET" style="margin-bottom:20px;">

<input type="text" name="search" placeholder="Search by Name or Address" class="srch large-search">

    <input type="month" class="srch" name="month" 
           value="<?= isset($_GET['month']) ? $_GET['month'] : '' ?>">

    <button type="submit" class="btn">Search</button>
    <a href="admin_dashboard.php" class="hm">Go Back</a>
</form>

<table>
  <thead>
    <tr>
      <th>Order ID</th>
      <th>Customer</th>
      <th>Email</th>
      <th>Product</th>
      <th>Qty</th>
      <th>Price</th>
      <th>Total</th>
      <th>Address</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>
    <?php
    if($result->num_rows > 0){
      while($row = $result->fetch_assoc()){
        echo "<tr>
          <td>{$row['order_id']}</td>
          <td>{$row['u_name']}</td>
          <td>{$row['email']}</td>
          <td>{$row['p_name']}</td>
          <td>{$row['quantity']}</td>
          <td>₹{$row['price']}</td>
          <td>₹{$row['total_price']}</td>
          <td>".htmlspecialchars($row['c_address'] ?: 'Not Added')."</td>
          <td>{$row['order_date']}</td>
        </tr>";
      }
    } else {
      echo "<tr><td colspan='9' style='text-align:center;'>No orders found</td></tr>";
    }
    ?>
  </tbody>
</table>

</body>
</html>