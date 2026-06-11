<?php
include('../includes/session.php');
include('../includes/emp_auth_check.php');
include('../config/db.php');

$userId = $_SESSION['user_id'];

// Fetch employee profile
$query = "SELECT employees.*, users.name, users.email, departments.dep_name
FROM employees
JOIN users ON employees.user_id = users.id
JOIN departments ON employees.department_id = departments.id
WHERE users.id = '$userId'";

$result = mysqli_query($conn, $query);
$emp = mysqli_fetch_assoc($result);

if (!$emp) {
    echo "Profile not found";
    exit();
}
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
    <div class="profile-container">
        <h2>My Profile</h2>
        <div class="profile-card">
            <div class="profile-img">
                <img src="../uploads/<?php echo $emp['profileImage']; ?>" alt="Profile Image">
            </div>
            <div class="profile-info">
                <p><b>Name:</b>
                    <?php echo $emp['name']; ?>
                </p>
                <p><b>Email:</b>
                    <?php echo $emp['email']; ?>
                </p>
                <p><b>Employee ID:</b>
                    <?php echo $emp['employee_id']; ?>
                </p>
                <p><b>Department:</b>
                    <?php echo $emp['dep_name']; ?>
                </p>
                <p><b>Designation:</b>
                    <?php echo $emp['designation']; ?>
                </p>
                <p><b>Gender:</b>
                    <?php echo $emp['gender']; ?>
                </p>
                <p><b>Marital Status:</b>
                    <?php echo $emp['marital_status']; ?>
                </p>
                <p><b>Salary:</b> ₹
                    <?php echo $emp['salary']; ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>