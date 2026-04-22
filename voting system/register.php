<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
    
<form method="POST">
<h2>Voter Registration</h2>
Name: <input type="text" name="name"><br><br>
Email: <input type="email" name="email"><br><br>
Password: <input type="password" name="password"><br><br>

<input type="submit" name="register" value="Register">
</form>


<?php

if(isset($_POST['register']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];

$query="INSERT INTO voters(name,email,password) 
VALUES('$name','$email','$password')";

mysqli_query($conn,$query);

echo "<div class='message-container'><p class='success-msg'>Registered Successfully</p></div>";
}

?>

</body>
</html>