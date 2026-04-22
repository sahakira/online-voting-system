<!DOCTYPE html>
<html>
<head>
<title>Online Voting System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<div id="headerSection">
<h1>Online Voting System</h1>
</div>
<hr>
<div id="loginSection">
<h2>Login</h2>

<select id="role">
  <option value="1">Voter</option>
  <option value="2">Candidate</option>
</select><br><br>

<button type="button" onclick="redirectLogin()">Login</button><br><br>
New user? <a href="register.php">Register here</a>

</div>
</div>

<script>
function redirectLogin() {
    var role = document.getElementById('role').value;
    if(role == 2) {
        window.location.href = 'candidate_login.php';
    } else {
        window.location.href = 'login.php';
    }
}
</script>

</body>