<?php

session_start();
include "config.php";

$id = $_SESSION['id'] ?? '';

if (!$id) {
    header("location: login.php");
    exit();
}

$query = "SELECT * FROM test WHERE id='$id'";
$result = mysqli_query($connection, $query);
$loggedUser = mysqli_fetch_assoc($result);

$email = $loggedUser['email'];
$status = $loggedUser['status'];

$users = mysqli_query($connection, "SELECT * FROM test");

?>

<h1><?php echo $email ?></h1>
<a href="logout.php">Logout</a>

<?php
$msg = $_GET['status'] ?? '';
if ($msg) {
    echo $msg;
}
?>

<table border="1">

<tr>
<th>ID</th>
<th>Email</th>

<?php if ($status == 1) { ?>
<th>Edit</th>
<th>Delete</th>
<?php } ?>

</tr>

<?php while ($data = mysqli_fetch_assoc($users)) { ?>

<tr>

<td><?php echo $data['id'] ?></td>
<td><?php echo $data['email'] ?></td>

<?php if ($status == 1) { ?>

<td>
<a href="edit.php?editId=<?php echo $data['id'] ?>">Edit</a>
</td>

<td>
<a href="delete.php?deleteId=<?php echo $data['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>

<?php } ?>

</tr>

<?php } ?>

</table>