<?php
include('../includes/session.php');
include('../includes/emp_auth_check.php');
include('../config/db.php');

$page = $_GET['page'] ?? 'dashboard';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/employee.css">
</head>
<body>

    <!-- Navbar -->
    <?php include('../includes/newNavbar.php'); ?>
    
    <hr>
    <div class="emp-content">

        <!-- Sidebar -->
        <?php include('../includes/sidebar.php'); ?>

        <!-- Dynamic Page Content -->
        <div class="outlet">
            <?php

            $pages = [
                'dashboard' => 'dashboard.php',
                'profile' => 'profile.php',
                'leaves' => 'leaves.php',
                'view_leave_history' => 'view_leave_history.php',
                'emp_view_salary' => 'emp_view_salary.php',
                'view_attendance' => 'view_attendance.php',
                'empSettings' => 'empSettings.php'
            ];

            if (!array_key_exists($page, $pages)) {
                $page = 'dashboard';
            }

            include($pages[$page]);
            ?>
        </div>

    </div>

</body>
</html>