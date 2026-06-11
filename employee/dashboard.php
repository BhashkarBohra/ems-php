<?php
include('../includes/session.php');
include('../includes/emp_auth_check.php');
include('../config/db.php');

$userId = $_SESSION['user_id'];

// Get employee details
$query = "SELECT employees.*, users.name, users.email, departments.dep_name
FROM employees
JOIN users ON employees.user_id = users.id
JOIN departments ON employees.department_id = departments.id
WHERE users.id = '$userId'";

$result = mysqli_query($conn, $query);
$employee = mysqli_fetch_assoc($result);

if (!$employee) {
    echo "Employee not found";
    exit();
}

// Leaves count
$leaveQuery = "SELECT COUNT(*) as total_leaves FROM leaves WHERE employee_id = '{$employee['id']}'";
$leaveResult = mysqli_query($conn, $leaveQuery);
$leaveData = mysqli_fetch_assoc($leaveResult);

// Salary count
$salaryQuery = "SELECT COUNT(*) as total_salary FROM salary WHERE employee_id = '{$employee['id']}'";
$salaryResult = mysqli_query($conn, $salaryQuery);
$salaryData = mysqli_fetch_assoc($salaryResult);

// Attendance count
$attQuery = "SELECT COUNT(*) as total_attendance FROM attendance WHERE employee_id = '{$employee['id']}'";
$attResult = mysqli_query($conn, $attQuery);
$attData = mysqli_fetch_assoc($attResult);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    
    <link rel="stylesheet" href="../assets/css/employee.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>
    <div class="dashboard">
        <h2>Welcome,
            <span class="emp-name"><?php echo $employee['name']; ?></span> 
        </h2>

        <div class="dashboard-cards">
            <div class="card">
                <h3>Department</h3>
                <p>
                    <?php echo $employee['dep_name']; ?>
                </p>
            </div>
            <div class="card">
                <h3>Total Leaves</h3>
                <p>
                    <?php echo $leaveData['total_leaves']; ?>
                </p>
            </div>
            <div class="card">
                <h3>Salary Records</h3>
                <p>
                    <?php echo $salaryData['total_salary']; ?>
                </p>
            </div>
            <div class="card">
                <h3>Attendance</h3>
                <p>
                    <?php echo $attData['total_attendance']; ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>