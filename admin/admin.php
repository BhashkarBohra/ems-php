<?php
include('../includes/session.php');
include('../includes/admin_auth_check.php');

$page = $_GET['page'] ?? 'adminDashboard';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <!-- Navbar -->
    <?php include('../includes/newNavbar.php'); ?>

    <hr>

    <div class="admin-content">

        <!-- Sidebar -->
        <?php include('../includes/adminSidebar.php'); ?>

        <!-- Dynamic Page Content -->
        <div class="outlet">
            <?php

            $pages = [
                'adminDashboard' => 'adminDashboard.php',

                'employeesManagement' => 'employees/employeesManagement.php',
                'add_employee' => 'employees/add_employee.php',
                'edit_employee' => 'employees/edit_employee.php',
                'view_employee' => 'employees/view_employee.php',

                'departments' => 'departments/departments.php',
                'add_department' => 'departments/add_department.php',
                'edit_department' => 'departments/edit_department.php',

                'leave_history' => 'leaves/leave_history.php',
                'manage_leaves' => 'leaves/manage_leaves.php',
                'view_leaves' => 'leaves/view_leaves.php',

                'add_salary' => 'salary/add_salary.php',
                'salary_history' => 'salary/salary_history.php',
                'view_salary' => 'salary/view_salary.php',
                
                'attendance' => 'attendance/attendance.php',
                'attendance-report' => 'attendance/attendance_report.php',
                'settings' => 'settings/settings.php'
            ];

            if (!array_key_exists($page, $pages)) {
                $page = 'adminDashboard';
            }

            include($pages[$page]);
            ?>
        </div>

    </div>

</body>

</html>