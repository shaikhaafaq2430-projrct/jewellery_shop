<?php
include('includes/db_connect.php');
session_start();

if (isset($_POST['admin_login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE a_name='$username' AND password='$password' LIMIT 1");
    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['admin'] = $row['a_name'];
        header("Location: admin_dashboard.php");
        exit;
       
    } else {
        $error = "Invalid Admin Credentials";
    }
}
include('includes/header.php');
?>

<div class="form-container">
    <h2>Admin Login</h2>
    <?php if(isset($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn" name="admin_login">Login</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
