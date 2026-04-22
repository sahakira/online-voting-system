<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<h2>ADMIN LOGIN</h2>
<form method="POST">
Username: <input type="text" name="username"><br><br>
Password: <input type="password" name="password"><br><br>
<input type="submit" name="login" value="Login">
</form>
</body>
</html>

<?php
if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $query = "SELECT * FROM admin WHERE username='$username' 
    AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $_SESSION['admin'] = $username;
        header("location:admin_dashboard.php");
        exit();
    } else {
        echo "<p style='color:red;'>Invalid login</p>";
    }
}
?>