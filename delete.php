delete.php:

<?php

include("config.php");
$deleteid = $_GET['deleteId'] ?? '';
if ($deleteid) {
    $query = "delete from test where id = $deleteid";
    mysqli_query($connection,$query);

    header('location: all_users.php');
}

?>