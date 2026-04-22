<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login online voting system </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="POST">
    <div class="box">
        <h2>LOGIN</h2>

Email: <input type="email" name="email"><br><br>
Password: <input type="password" name="password"><br><br>

<input type="submit" name="login" value="Login">

</form>
<?php if(isset($error)) echo"<p style='color:red;'>$error</p>";?>
</div>
</body>
</html>

<?php

if(isset($_POST['login']))
{
$email=$_POST['email'];
$password=$_POST['password'];

$query="SELECT * FROM voters WHERE email='$email' 
AND password='$password'";

$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
$_SESSION['user']=$email;
if(isset($_POST['role']) && $_POST['role'] == 2) {
    header("location:candidate_login.php");
} else {
    header("location:vote.php");
}
exit();
}
else
{
echo "Invalid login";
}
}

?>