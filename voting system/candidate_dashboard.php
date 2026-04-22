<?php
session_start();
if(!isset($_SESSION['candidate'])) {
    header("location:candidate_login.php");
    exit();
}
include "db.php";
$email = $_SESSION['candidate'];
$query = "SELECT * FROM candidates WHERE email='$email'";
$result = mysqli_query($conn, $query);
$candidate = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>Candidate Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<h2>Welcome, <?php echo $candidate['name']; ?></h2>
<p>Party: <?php echo $candidate['party']; ?></p>
<p>Total Votes: <?php echo $candidate['votes']; ?></p>
<br>
<a href="result.php"><button>View All Results</button></a>
<a href="logout.php"><button>Logout</button></a>
</div>
</body>
</html>