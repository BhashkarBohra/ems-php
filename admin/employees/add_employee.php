<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

$message = "";

// FETCH DEPARTMENTS
$departments = [];
$result = $conn->query("SELECT id, dep_name FROM departments");
while ($row = $result->fetch_assoc()) {
    $departments[] = $row;
}

// FORM SUBMIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $employeeId = $_POST['employeeId'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $marital_status = $_POST['marital_status'];
    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // IMAGE UPLOAD
    $imageName = "";
    if ($_FILES['image']['error'] === 0) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $imageName);
    }

    // STEP 1: INSERT USER
    $stmt1 = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt1->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt1->execute()) {

        $user_id = $stmt1->insert_id; // important

        // STEP 2: INSERT EMPLOYEE
        $stmt2 = $conn->prepare("INSERT INTO employees 
        (user_id, employee_id, dob, gender, marital_status, designation, department_id, salary, profileImage) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt2->bind_param(
            "isssssiss",
            $user_id,
            $employeeId,
            $dob,
            $gender,
            $marital_status,
            $designation,
            $department,
            $salary,
            $imageName
        );

        if ($stmt2->execute()) {
            header("Location: admin.php?page=employeesManagement");
            exit();
        } else {
            $message = "Error adding employee";
        }

    } else {
        $message = "Error creating user (email may already exist)";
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

<div class="add-employees">
    <div class="add-emp-container">
        <h3>Add Employee</h3>

        <?php if (!empty($message)): ?>
            <p style="color:red;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="emp-form-container">

                <div>
                    <p>Name</p>
                    <input type="text" name="name" required>
                </div>

                <div>
                    <p>Email</p>
                    <input type="email" name="email" required>
                </div>

                <div>
                    <p>Employee ID</p>
                    <input type="text" name="employeeId" required>
                </div>

                <div>
                    <p>Date of Birth</p>
                    <input type="date" name="dob" required>
                </div>

                <div>
                    <p>Gender</p>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div>
                    <p>Marital Status</p>
                    <select name="marital_status" required>
                        <option value="">Select Status</option>
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                    </select>
                </div>

                <div>
                    <p>Designation</p>
                    <input type="text" name="designation" required>
                </div>

                <div>
                    <p>Department</p>
                    <select name="department" required>
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $dep): ?>
                            <option value="<?php echo $dep['id']; ?>">
                                <?php echo $dep['dep_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <p>Salary</p>
                    <input type="number" name="salary" required>
                </div>

                <div>
                    <p>Password</p>
                    <input type="password" name="password" required>
                </div>

                <div>
                    <p>Role</p>
                    <select name="role" required>
                        <option value="">Select Role</option>
                        <option value="admin">Admin</option>
                        <option value="employee">Employee</option>
                    </select>
                </div>

                <div>
                    <p>Upload Image</p>
                    <input type="file" name="image" required>
                </div>

            </div>

            <button type="submit" class="add-btn">Add Employee</button>

        </form>
    </div>
</div>

</body>
</html>