<link rel="stylesheet" href="registration-css/style.css">

<form action="task.php" method="post">

<div class="container">

<h1>Admin Register</h1>

<label>Email</label>
<input type="text" name="email" required>

<label>Password</label>
<input type="password" name="psw" required>

<hr>

<p>Already have account? <a href="login.php">Login</a></p>

<input type="hidden" name="status" value="1">
<input type="hidden" name="action" value="register">

<button type="submit" class="registerbtn2">Register</button>

</div>

</form>