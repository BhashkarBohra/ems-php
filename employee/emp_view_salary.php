<?php
include('../includes/session.php');
include('../includes/emp_auth_check.php');
include('../config/db.php');

$userId = $_SESSION['user_id'];

// Get employee id
$query = "SELECT id FROM employees WHERE user_id = '$userId'";
$result = mysqli_query($conn, $query);
$emp = mysqli_fetch_assoc($result);

$employee_id = $emp['id'];

// Fetch salary history
$sql = "SELECT * FROM salary 
        WHERE employee_id = '$employee_id' 
        ORDER BY pay_date DESC";

$result = mysqli_query($conn, $sql);

$count = 1;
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

<div class="emp-salary-History">

    <div class="title">
        <h3>My Salary History</h3>
    </div>

    <div class="emp-salary-details">

        <div class="emp-salary-list-table title">
            <b>S No.</b>
            <b>Basic Salary</b>
            <b>Allowance</b>
            <b>Deduction</b>
            <b>Net Salary</b>
            <b>Pay Date</b>
        </div>

        <?php if (mysqli_num_rows($result) == 0) { ?>
            <p>No salary records found</p>
        <?php } else { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="emp-salary-list-table">
                    <p><?php echo $count++; ?></p>
                    <p><?php echo $row['basic_salary']; ?></p>
                    <p><?php echo $row['allowances']; ?></p>
                    <p><?php echo $row['deductions']; ?></p>
                    <p><?php echo $row['net_salary']; ?></p>
                    <p><?php echo date("d-m-Y", strtotime($row['pay_date'])); ?></p>
                </div>
            <?php } ?>

        <?php } ?>

    </div>

</div>

</body>
</html>