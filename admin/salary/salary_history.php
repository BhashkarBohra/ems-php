<?php
include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// Get employee id from URL
$employeeId = $_GET['employee_id'] ?? '';

// Fetch Salary Data
$query = "SELECT salary.*, employees.employee_id AS emp_code, users.name 
FROM salary
JOIN employees ON salary.employee_id = employees.id
JOIN users ON employees.user_id = users.id
WHERE employees.employee_id = '$employeeId'
ORDER BY salary.id DESC";

$result = mysqli_query($conn, $query);

$count = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/salary.css">
</head>
<body>
    <div class="salary-History">
        <div class="title">
            <h3>Salary History</h3>
        </div>

        <div class="salary-details">
            <div class="salary-list-table title">
                <b>S No.</b>
                <b>Emp ID</b>
                <b>Name</b>
                <b>Salary</b>
                <b>Allowance</b>
                <b>Deduction</b>
                <b>Total</b>
                <b>Pay Date</b>
            </div>

            <?php if (mysqli_num_rows($result) == 0) { ?>
                <p>No salary records found</p>
            <?php } else { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="salary-list-table">
                    <p><?= $count++ ?></p>
                        <p><?= $row['emp_code'] ?></p>
                        <p><?= $row['name'] ?></p>
                        <p><?= $row['basic_salary'] ?></p>
                        <p><?= $row['allowances'] ?></p>
                        <p><?= $row['deductions'] ?></p>
                        <p><?= $row['net_salary'] ?></p>
                        <p><?= date("d-m-Y", strtotime($row['pay_date'])) ?></p>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</body>
</html>