<?php
include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// Fetch Departments
$departments = mysqli_query($conn, "SELECT * FROM departments");

// Default
$employees = [];
$basic_salary = "";

// Fetch Employees (Department wise)
if (isset($_POST['department'])) {
    $dep_id = $_POST['department'];

    $employees = mysqli_query($conn, "
        SELECT employees.id, users.name 
        FROM employees
        JOIN users ON employees.user_id = users.id
        WHERE employees.department_id = '$dep_id'
    ");
}

// Fetch Basic Salary (Employee wise)
if (isset($_POST['employee_id'])) {

    $emp_id = $_POST['employee_id'];

    $query = mysqli_query($conn, "
        SELECT salary 
        FROM employees 
        WHERE id = '$emp_id'
    ");

    if ($row = mysqli_fetch_assoc($query)) {
        $basic_salary = $row['salary'];
    }
}

// Add Salary
if (isset($_POST['add_salary'])) {

    $employee_id = $_POST['employee_id'];
    $basic_salary = $_POST['basic_salary'];
    $allowances = $_POST['allowances'];
    $deductions = $_POST['deductions'];
    $pay_date = $_POST['pay_date'];

    // Net Salary
    $net_salary = $basic_salary + $allowances - $deductions;

    $query = "INSERT INTO salary 
    (employee_id, basic_salary, allowances, deductions, net_salary, pay_date)
    VALUES 
    ('$employee_id', '$basic_salary', '$allowances', '$deductions', '$net_salary', '$pay_date')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Salary Added Successfully');
        window.location.href='admin.php?page=add_salary'</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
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
    <div class="salary-page">
        <div class="add-salary-top">
            <a href="admin.php?page=view_salary">
                <button>View Salary History</button>
            </a>
        </div>
    
    <div class="add-salary">
        
        <div class="add-salary-container">
            <h3>Add Salary</h3>

            <form method="POST">
                <div class="salary-form-container">
                    <!-- Department -->
                    <div>
                        <p>Department</p>
                        <select name="department" onchange="this.form.submit()" required>
                            <option value="">Select Department</option>

                            <?php while($dep = mysqli_fetch_assoc($departments)) { ?>
                                <option value="<?= $dep['id']; ?>"
                                <?= (isset($_POST['department']) && $_POST['department'] == $dep['id']) ? 'selected' : '' ?>>
                                    <?= $dep['dep_name']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- Employee -->
                    <div>
                        <p>Employee</p>
                        <select name="employee_id" onchange="this.form.submit()" required>
                            <option value="">Select Employee</option>

                            <?php
                            if ($employees && mysqli_num_rows($employees) > 0) {
                                while($emp = mysqli_fetch_assoc($employees)) {
                            ?>
                            <option value="<?= $emp['id']; ?>"
                            <?= (isset($_POST['employee_id']) && $_POST['employee_id'] == $emp['id']) ? 'selected' : '' ?>>
                                <?= $emp['name']; ?>
                            </option>
                            <?php
                                }
                            } else {
                                echo "<option>No Employees Found</option>";
                            }
                            ?>
                        </select>
                    </div>

                <!-- Basic Salary -->
                <div>
                    <p>Basic Salary</p>
                    <input type="number" name="basic_salary" value="<?= $basic_salary ?>" placeholder="Salary" required>
                </div>

                <!-- Allowances -->
                <div>
                    <p>Allowances</p>
                    <input type="number" name="allowances" placeholder="Allowances" required>
                </div>

                <!-- Deductions -->
                <div>
                    <p>Deductions</p>
                    <input type="number" name="deductions" placeholder="Deductions" required>
                </div>

                <!-- Pay Date -->
                <div>
                    <p>Pay Date</p>
                    <input type="date" name="pay_date" required>
                </div>

            </div>

            <button type="submit" name="add_salary" class="add-btn">
                Add Salary
            </button>

        </form>

    </div>
</div>
</div>
</body>
</html>