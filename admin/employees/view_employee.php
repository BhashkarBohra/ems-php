<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// CHECK ID
if (!isset($_GET['id'])) {
    echo "Invalid Request";
    exit();
}

$id = $_GET['id'];

// FIXED JOIN QUERY
$stmt = $conn->prepare("
    SELECT 
        employees.*, 
        users.name, 
        users.email,
        departments.dep_name 
    FROM employees
    JOIN users ON employees.user_id = users.id
    JOIN departments ON employees.department_id = departments.id
    WHERE employees.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Employee not found";
    exit();
}

$employee = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/employeesManagement.css">
</head>

<body>

    <div class="view-emp-container">
        <h3>Employees Details</h3>

        <div class="view-emp-content">

            <div>
                <!-- SAME IMAGE STRUCTURE -->
                <img src="../uploads/<?php echo $employee['profileImage']; ?>" alt="">
            </div>

            <div class="view-emp-data">

                <!-- SAME FORMAT (pre tags) -->
                <pre><b>Name:  </b> <?php echo $employee['name']; ?></pre>

                <pre><b>Employee ID:  </b> <?php echo $employee['employee_id']; ?></pre>

                <pre><b>Date of Birth:  </b> <?php echo $employee['dob']; ?></pre>

                <pre><b>Gender:  </b> <?php echo $employee['gender']; ?></pre>

                <pre><b>Department:  </b> <?php echo $employee['dep_name']; ?></pre>

                <pre><b>Marital Status:  </b> <?php echo $employee['marital_status']; ?></pre>

                <pre><b>Salary:  </b> <?php echo $employee['salary']; ?></pre>

                <pre><b>Email:  </b> <?php echo $employee['email']; ?></pre>

            </div>

        </div>
    </div>

</body>

</html>