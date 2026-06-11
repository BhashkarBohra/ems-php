<?php
include('../config/db.php');

$name = 'ram';
$email = 'ram123@gmail.com';
$password = 'ram123';
$role = 'admin';

// PASSWORD HASH
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (name, email, password, role)
VALUES ('$name', '$email', '$hashedPassword', '$role')";

mysqli_query($conn, $query);
?>