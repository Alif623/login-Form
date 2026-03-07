<?php

session_start();
include "config.php";

$action = $_POST['action'] ?? '';

if ($action === "register") {

    $email = $_POST['email'] ?? "";
    $password = $_POST['psw'] ?? "";
    $status = $_POST['status'] ?? ""; 

    if ($email && $password) {

        $query = "INSERT INTO test(email,password,status) VALUES('$email','$password','$status')";
        $result = mysqli_query($connection, $query);

        if ($result) {

            $_SESSION['id'] = mysqli_insert_id($connection);

            header("location: all_users.php");
            exit();

        } else {
            echo "Insert Failed";
        }
    }
}


else if ($action === "login") {

    $email = $_POST['email'] ?? "";
    $password = $_POST['psw'] ?? "";

    $query = "SELECT * FROM test WHERE email='$email'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) > 0) {

        $data = mysqli_fetch_assoc($result);

        if ($data['password'] == $password) {

            $_SESSION['id'] = $data['id'];
            header("location: all_users.php");
            exit();

        } else {

            $msg = "Password incorrect";
            header("location: login.php?status=$msg");
            exit();

        }

    } else {

        $msg = "Email not registered";
        header("location: login.php?status=$msg");
        exit();

    }

}


else if ($action === "edit") {

    $editId = $_GET['editId'];
    $email = $_POST['email'];

    $query = "UPDATE test SET email='$email' WHERE id='$editId'";
    mysqli_query($connection, $query);

    header("location: all_users.php");
    exit();
}

?>