<?php
include "config.php";

$editId = $_GET['editId'];
$query = "SELECT * FROM test WHERE id='$editId' ";
$res = mysqli_query($connection, $query);
$data = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
    <form action="task.php?editId=<?php echo $editId ?>" method="post">
        <label for="fname">Email</label>
        <input type="text" value="<?php echo $data['email'] ?>" id="fname" name="email">
        
        <input type="hidden" value="edit" name="action">
        <input type="submit" name="submit" value="Update">
    </form>
</body>
</html>