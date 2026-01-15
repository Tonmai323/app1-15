<?php
include "db_connect.php";

$name = $_POST['name'];
$sex = $_POST['sex'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$birthday = $_POST['birthday'];

$sql = "INSERT INTO users (name, sex, phone, email, birthday)
        VALUES ('$name','$sex','$phone','$email','$birthday')";

$conn->query($sql);
header("location: show_users.php");
?>
