<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: ../auth/employee_login.php");
    exit();
}
?>