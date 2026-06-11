<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

$message = "";

// CHECK ID
if (!isset($_GET['id'])) {
    echo "Invalid Request";
    exit();
}

$id = $_GET['id'];

// FETCH EXISTING DATA (JOIN)
$stmt = $conn->prepare("
    SELECT 
        employees.*, 
        users.name,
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

// FETCH DEPARTMENTS
$departments = [];
$res = $conn->query("SELECT id, dep_name FROM departments");
while ($row = $res->fetch_assoc()) {
    $departments[] = $row;
}

// UPDATE LOGIC
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $marital_status = $_POST['marital_status'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    $department = $_POST['department'];

    // UPDATE USERS TABLE (name)
    $stmt1 = $conn->prepare("UPDATE users SET name=? WHERE id=?");
    $stmt1->bind_param("si", $name, $employee['user_id']);
    $stmt1->execute();

    // UPDATE EMPLOYEES TABLE
    $stmt2 = $conn->prepare("
        UPDATE employees 
        SET marital_status=?, designation=?, salary=?, department_id=? 
        WHERE id=?
    ");

    $stmt2->bind_param("ssiii",
        $marital_status,
        $designation,
        $salary,
        $department,
        $id
    );

    if ($stmt2->execute()) {
        header("Location: admin.php?page=employeesManagement");
        exit();
    } else {
        $message = "Error updating employee";
    }
}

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

<div class="add-employees edit-emp">
    <div class="add-emp-container">

        <h3>Edit Employee</h3>

        <?php if (!empty($message)): ?>
            <p style="color:red;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST">

            <div class="emp-form-container">

                <div>
                    <p>Name</p>
                    <input type="text" name="name"
                        value="<?php echo $employee['name']; ?>" required>
                </div>

                <div>
                    <p>Marital Status</p>
                    <select name="marital_status" required>
                        <option value="">Select Status</option>
                        <option value="single" <?php if($employee['marital_status']=="single") echo "selected"; ?>>Single</option>
                        <option value="married" <?php if($employee['marital_status']=="married") echo "selected"; ?>>Married</option>
                    </select>
                </div>

                <div>
                    <p>Designation</p>
                    <input type="text" name="designation"
                        value="<?php echo $employee['designation']; ?>" required>
                </div>

                <div>
                    <p>Salary</p>
                    <input type="number" name="salary"
                        value="<?php echo $employee['salary']; ?>" required>
                </div>

            </div>

            <div class="edit-emp-dep">
                <p>Department</p>

                <select name="department" required>
                    <option value="">Select Department</option>

                    <?php foreach ($departments as $dep): ?>
                        <option value="<?php echo $dep['id']; ?>"
                            <?php if ($employee['department_id'] == $dep['id']) echo "selected"; ?>>
                            <?php echo $dep['dep_name']; ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="add-btn">Update Employee</button>

        </form>

    </div>
</div>

</body>
</html>