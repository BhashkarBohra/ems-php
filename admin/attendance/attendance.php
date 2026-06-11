<?php
include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// MARK / UPDATE ATTENDANCE
if (isset($_POST['status']) && isset($_POST['emp_id'])) {

    $status = $_POST['status'];
    $emp_id = $_POST['emp_id'];
    $today = date("Y-m-d");

    $check = mysqli_query($conn, "SELECT * FROM attendance WHERE employee_id='$emp_id' AND date='$today'");

    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE attendance 
                             SET status='$status' 
                             WHERE employee_id='$emp_id' AND date='$today'");
    } else {
        mysqli_query($conn, "INSERT INTO attendance (employee_id, status, date) 
                             VALUES ('$emp_id', '$status', '$today')");
    }

    // redirect (important)
    header("Location: admin.php?page=attendance");
    exit();
}

// FETCH ALL EMPLOYEES + TODAY ATTENDANCE

$sql = "SELECT 
            employees.id AS emp_id,
            employees.employee_id,
            users.name,
            departments.dep_name,
            attendance.status
        FROM employees
        JOIN users ON employees.user_id = users.id
        JOIN departments ON employees.department_id = departments.id
        LEFT JOIN attendance 
            ON attendance.employee_id = employees.id 
            AND attendance.date = CURDATE()
        ORDER BY employees.id DESC";

$result = mysqli_query($conn, $sql);

$count = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/attendance.css">
</head>

<body>

    <div class="attendance">

        <div class="attendance-top">
            <div class="title">
                <h2>Manage Attendance</h2>
            </div>

            <!-- Search -->
            <div class="attendance-top">
                <form method="GET"action="admin.php">
                    <input type="hidden" name="page" value="attendance">
                    <input type="text" name="search" placeholder="Search By Department">
                    <button type="submit">Search</button>
                </form>
            </div>
        </div>

        <div class="title2">
            <h3>Mark Attendance for Date
                <?php echo date("Y-m-d"); ?>
            </h3>
        </div>

        <div class="attendance-details">

            <div class="attendance-table title">
                <b>S No.</b>
                <b>Name</b>
                <b>Emp Id</b>
                <b>Department</b>
                <b>Action</b>
            </div>

            <?php if (mysqli_num_rows($result) == 0) { ?>
            <p>No employees found</p>
            <?php } else { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) {

                // Filter by department
                if (isset($_GET['search']) && $_GET['search'] != '') {
                    if (!stristr($row['dep_name'], $_GET['search'])) {
                        continue;
                    }
                }
            ?>

            <div class="attendance-table">
                <p>
                    <?php echo $count++; ?>
                </p>
                <p>
                    <?php echo $row['name']; ?>
                </p>
                <p>
                    <?php echo $row['employee_id']; ?>
                </p>
                <p>
                    <?php echo $row['dep_name']; ?>
                </p>

                <?php if ($row['status'] == NULL) { ?>
                <div class="attendance-action">

    <form method="POST">
        <input type="hidden" name="emp_id" value="<?php echo $row['emp_id']; ?>">
        <input type="hidden" name="status" value="Present">
        <button type="submit" class="attend-present">Present</button>
    </form>

    <form method="POST">
        <input type="hidden" name="emp_id" value="<?php echo $row['emp_id']; ?>">
        <input type="hidden" name="status" value="Absent">
        <button type="submit" class="attend-absent">Absent</button>
    </form>

    <form method="POST">
        <input type="hidden" name="emp_id" value="<?php echo $row['emp_id']; ?>">
        <input type="hidden" name="status" value="Sick">
        <button type="submit" class="attend-sick">Sick</button>
    </form>

    <form method="POST">
        <input type="hidden" name="emp_id" value="<?php echo $row['emp_id']; ?>">
        <input type="hidden" name="status" value="Leave">
        <button type="submit" class="attend-leave">Leave</button>
    </form>

</div>
                <?php } else { ?>
                <p>
                    <?php
                        if ($row['status'] == 'Present') {
                            echo "<span style='color:green;font-weight:bold;'>Present</span>";
                        } elseif ($row['status'] == 'Absent') {
                            echo "<span style='color:red;font-weight:bold;'>Absent</span>";
                        } elseif ($row['status'] == 'Sick') {
                            echo "<span style='color:orange;font-weight:bold;'>Sick</span>";
                        } else {
                            echo "<span style='color:blue;font-weight:bold;'>Leave</span>";
                        }
                        ?>
                </p>
                <?php } ?>

            </div>

            <?php } ?>
            <?php } ?>

        </div>

    </div>

</body>

</html>