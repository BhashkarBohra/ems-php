<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// Fetch Total Employee
$res1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='employee'");
$totalEmployees = mysqli_fetch_assoc($res1)['total'];

// Total Departments
$res2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM departments");
$totalDepartments = mysqli_fetch_assoc($res2)['total'];

// Total Salary (Sum)

$currentMonth = date('m');
$currentYear = date('Y');

$res3 = mysqli_query($conn, "SELECT SUM(net_salary) AS total 
    FROM salary 
    WHERE MONTH(pay_date) = '$currentMonth'
    AND YEAR(pay_date) = '$currentYear'
");

$totalSalary = mysqli_fetch_assoc($res3)['total'] ?? 0;

// Leave Summary
$res4 = mysqli_query($conn, "SELECT 
    COUNT(*) AS applied,
    SUM(CASE WHEN status='approved' THEN 1 ELSE 0 END) AS approved,
    SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) AS pending,
    SUM(CASE WHEN status='rejected' THEN 1 ELSE 0 END) AS rejected
FROM leaves");

$leave = mysqli_fetch_assoc($res4);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/adminDashboard.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="admin-dash">
        <h1>Dashboard Overview</h1>
        <div class="admin-dash-boxes">
            <div class="admin-dash-container">
                <div class="admin-dash-icon bg-green">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="admin-dash-content">
                    <h3>Total Employees</h3>
                    <p>
                        <?php echo $totalEmployees; ?>
                    </p>
                </div>
            </div>

            <div class="admin-dash-container">
                <div class="admin-dash-icon bg-yellow">
                    <i class="fa-solid fa-building"></i>
                </div>
                <div class="admin-dash-content">
                    <h3>Total Departments</h3>
                    <p>
                        <?php echo $totalDepartments; ?>
                    </p>
                </div>
            </div>

            <div class="admin-dash-container">
                <div class="admin-dash-icon bg-red">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <div class="admin-dash-content">
                    <h3>Monthly Pay</h3>
                    <p>₹
                        <?php echo $totalSalary; ?>
                    </p>
                </div>
            </div>
        </div>

        <h1 class="h1-center">Leave Details</h1>

        <div class="admin-dash-Second-boxes">
            <div class="admin-dash-container">
                <div class="admin-dash-icon">
                    <i class="fa-solid fa-file"></i>
                </div>
                <div class="admin-dash-content">
                    <h3>Leave Applied</h3>
                    <p>
                        <?php echo $leave['applied'] ?? 0?>
                    </p>
                </div>
            </div>

            <div class="admin-dash-container">
                <div class="admin-dash-icon bg-green">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div class="admin-dash-content">
                    <h3>Leave Approved</h3>
                    <p>
                        <?php echo $leave['approved'] ?? 0; ?>
                    </p>
                </div>
            </div>

            <div class="admin-dash-container">
                <div class="admin-dash-icon bg-yellow">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div class="admin-dash-content">
                    <h3>Leave Pending</h3>
                    <p>
                        <?php echo $leave['pending'] ?? 0; ?>
                    </p>
                </div>
            </div>

            <div class="admin-dash-container">
                <div class="admin-dash-icon bg-red">
                    <i class="fa-solid fa-times-circle"></i>
                </div>
                <div class="admin-dash-content">
                    <h3>Leave Rejected</h3>
                    <p>
                        <?php echo $leave['rejected'] ?? 0; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>