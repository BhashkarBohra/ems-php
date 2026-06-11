<?php
include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// Get filters
$search = $_GET['search'] ?? '';
$date = $_GET['date'] ?? date('Y-m-d');

// Query
$query = "SELECT attendance.*, 
       employees.employee_id,
       users.name,
       departments.dep_name
FROM attendance
JOIN employees ON attendance.employee_id = employees.id
JOIN users ON employees.user_id = users.id
JOIN departments ON employees.department_id = departments.id
WHERE DATE(attendance.date) = ?
";

$params = [$date];
$types = "s";

// Search filter
if (!empty($search)) {
    $query .= " AND employees.employee_id LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

$query .= " ORDER BY attendance.id DESC";

// Prepare
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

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

    <div class="attendance-report">

        <div class="attendance-report-top">
            <div class="title">
                <h2>Attendance Report</h2>
            </div>
            <form method="GET" action="admin.php">
                <input type="hidden" name="page" value="attendance-report">
                <input type="date" name="date" value="<?php echo $date; ?>" onchange="this.form.submit()">
            </form>

        </div>

        <div class="section">
            <h3 class="date">Date:
                <?php echo $date; ?>
            </h3>

            <!-- TABLE -->
    <div class="attendance-details">

        <div class="attendance-table title">
            <b>S No.</b>
            <b>Name</b>
            <b>Emp Id</b>
            <b>Department</b>
            <b>Status</b>
        </div>

        <?php if (mysqli_num_rows($result) == 0) { ?>
        <p>No attendance found</p>
        <?php } else { ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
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
                </div>
        <?php } ?>

        <?php } ?>

    </div>

            <!-- Show More Button -->
    <div class="see-more">
        <a href="admin.php?page=attendance-report&date=<?= date('Y-m-d', strtotime($date . ' -1 day')) ?>&search=<?= $search ?>">
            <button>Show Previous Day</button>
        </a>
        
    </div>

        </div>
    </div>
</body>
</html>