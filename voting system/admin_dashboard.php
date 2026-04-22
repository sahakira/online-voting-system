<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("location:admin_login.php");
    exit();
}
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<h2>Admin Dashboard</h2>
<a href="view_voters.php"><button>View Voters</button></a>
<a href="result.php"><button>View Results</button></a>
<a href="admin_logout.php"><button>Logout</button></a>
</div>
</body>
</html>