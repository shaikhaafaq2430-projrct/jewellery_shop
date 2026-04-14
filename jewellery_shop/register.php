<?php
session_start();
include('includes/db_connect.php');

if(isset($_POST['register'])){
    
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // password hash

    // insert new user
    $stmt = $conn->prepare("INSERT INTO users (u_name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $pass);

    if($stmt->execute()){
        
        // last inserted id
        $user_id = $conn->insert_id;

        // AUTO LOGIN
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user'] = $name;
        

        echo "<script>
                alert('Registration successful. Logged in!');
                window.location='index.php';
              </script>";
        exit;

    } else {
        echo "<script>alert('Something went wrong!');</script>";
    }
}
include('includes/header.php');
?>

<div class="form-container">
    <h2>Register</h2>
    <?php if(isset($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
    <form method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class = "btn" name="register">Register</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>

