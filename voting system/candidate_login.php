<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Candidate Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
     <h2>CANDIDATE LOGIN</h2>
<form method="POST">
      Email: <input type="email" name="email"><br><br>
      Password: <input type="password" name="password"><br><br>
     <input type="submit" name="login" value="Login">
</form>
</div>


<?php
if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "SELECT * FROM candidates WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) > 0) {
        $_SESSION['candidate'] = $email;
        header("location:candidate_dashboard.php");
        exit();
    } else {
        echo "<p style='color:red;'>Invalid login</p>";
    }
}
?>
</body>
</html