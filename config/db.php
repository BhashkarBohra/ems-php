<?php
$conn = mysqli_connect("localhost:3307", "root", "", "ems");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>