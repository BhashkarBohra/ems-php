<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// search filter
$search = $_GET['search'] ?? '';

$stmt = $conn->prepare("SELECT e.*, u.name, d.dep_name 
                        FROM employees e
                        JOIN users u ON e.user_id = u.id
                        JOIN departments d ON e.department_id = d.id
                        WHERE u.name LIKE ?");

$searchParam = "%" . $search . "%";

$stmt->bind_param("s", $searchParam);
$stmt->execute();
$result = $stmt->get_result();

$count = 1;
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
    <div class="employeesManagement">
        <div class="title">
            <h3>Manage Employees</h3>
        </div>

        <!-- Top Bar -->
        <div class="employees-top">
            <form method="GET" action="admin.php">
                <input type="hidden" name="page" value="employeesManagement">
                <input type="text" name="search" placeholder="Search By Emp Name"
                    value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>
            <a href="admin.php?page=add_employee">
                <button>Add new Employee</button>
            </a>
        </div>

        <!-- Table Header -->
        <div class="employees-details">
            <div class="emp-list-table title">
                <b>S No.</b>
                <b>Image</b>
                <b>Name</b>
                <b>Department</b>
                <b>DOB</b>
                <b>Action</b>
            </div>

            <?php if ($result->num_rows == 0): ?>
                <p>There are no employees to display</p>
            <?php else: ?>

                <?php while ($emp = $result->fetch_assoc()): ?>
                    <div class="emp-list-table">

                        <p><?php echo $count++; ?></p>

                        <div class="image">
                            <?php 
                            $image = !empty($emp['profileImage']) ? $emp['profileImage'] : 'default.png';
                            ?>
                            <img src="../uploads/<?php echo $image; ?>" 
                                 width="50"
                                 onerror="this.src='../uploads/default.png'">
                        </div>

                        <p><?php echo htmlspecialchars($emp['name']); ?></p>

                        <p><?php echo htmlspecialchars($emp['dep_name']); ?></p>

                        <p>
                            <?php echo !empty($emp['dob']) 
                                ? date("d-m-Y", strtotime($emp['dob'])) 
                                : 'N/A'; ?>
                        </p>

                        <div class="emp-action">

                            <a href="admin.php?page=view_employee&id=<?php echo $emp['id']; ?>">
                                <button class="emp-view">View</button>
                            </a>

                            <a href="admin.php?page=edit_employee&id=<?php echo $emp['id']; ?>">
                                <button class="emp-edit">Edit</button>
                            </a>

                            <a href="admin.php?page=salary_history&employee_id=<?php echo $emp['employee_id']; ?>">
                                <button class="emp-salary">Salary</button>
                            </a>

                            <a href="admin.php?page=leave_history&user_id=<?php echo $emp['user_id']; ?>">
                                <button class="dep-leave">Leave</button>
                            </a>

                        </div>
                    </div>
                <?php endwhile; ?>

            <?php endif; ?>

        </div>

    </div>

</body>

</html>