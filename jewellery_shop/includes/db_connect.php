<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "jewellery_shop";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
