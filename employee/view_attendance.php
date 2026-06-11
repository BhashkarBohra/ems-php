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

// Fetch attendance
$sql = "SELECT * FROM attendance 
        WHERE employee_id = '$employee_id' 
        ORDER BY date DESC";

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
    <div class="attendance-container">
        <h2>My Attendance</h2>
        <div class="attendance-table">
            <div class="attendance-row title">
                <b>S No</b>
                <b>Date</b>
                <b>Status</b>
            </div>

            <?php if (mysqli_num_rows($result) == 0) { ?>
            <p>No attendance records found</p>
            <?php } else { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="attendance-row">
                <p>
                    <?php echo $count++; ?>
                </p>
                <p>
                    <?php echo date("d-m-Y", strtotime($row['date'])); ?>
                </p>
                <p>
                    <?php echo $row['status']; ?>
                </p>
            </div>
            <?php } ?>

            <?php } ?>
        </div>
    </div>
</body>

</html>