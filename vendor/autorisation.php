<?php
    $connect = require_once('connect.php');

    $email = $_POST['email'];
    $password = $_POST["password"];

    $sql = mysqli_query($connect, "SELECT * FROM Users WHERE email = '{$email}' and password = '{$password}'");

    if (mysqli_num_rows($sql) == 1){
        session_start();
        $idUser = mysqli_fetch_array($sql);
        $_SESSION["id"] = $idUser['id'];
        header("Location: ../lk.php");     
    }
    else{
        header("Location: ../registration.html");
    }
?>