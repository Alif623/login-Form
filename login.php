<link rel="stylesheet" href="registration-css/style.css">

<form action="task.php" method="post">

<h1 class="admin">Admin Login</h1>

<?php
$status = $_GET['status'] ?? '';
if ($status) {
    echo $status;
}
?>

<div class="container">

<label>Email</label>
<input type="text" name="email" required>

<label>Password</label>
<input type="password" name="psw" required>

<hr>

<p>Don't have account? <a href="registration.php">Register</a></p>

<button type="submit" class="registerbtn1">Login</button>

</div>

<input type="hidden" name="action" value="login">

</form>