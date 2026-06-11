<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// FILTERS
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// QUERY (WITH DAYS CALCULATION)
$sql = "
SELECT 
    leaves.*, 
    employees.employee_id,
    users.name,
    departments.dep_name,
    DATEDIFF(leaves.end_date, leaves.start_date) + 1 AS total_days
FROM leaves
JOIN employees ON leaves.employee_id = employees.id
JOIN users ON employees.user_id = users.id
JOIN departments ON employees.department_id = departments.id
WHERE 1
";

// SEARCH
if (!empty($search)) {
    $sql .= " AND employees.employee_id LIKE '%$search%'";
}

// STATUS FILTER
if (!empty($status)) {
    $sql .= " AND leaves.status = '$status'";
}

$result = $conn->query($sql);
$count = 1;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/leaves.css">
</head>

<body>
    <div class="leaves">
        <div class="title">
            <h3>Leaves</h3>
        </div>

        <!--  SEARCH + FILTER -->
        <div class="leaves-top">
            <form method="GET" action="admin.php">
                <input type="hidden" name="page" value="manage_leaves">
                <input type="text" name="search" placeholder="Search By Emp ID" value="<?php echo $search; ?>">
                <button type="submit">Search</button>
            </form>

            <div class="leave-filter">
                <a href="admin.php?page=manage_leaves&status=Pending"><button>Pending</button></a>
                <a href="admin.php?page=manage_leaves&status=Approved"><button>Approved</button></a>
                <a href="admin.php?page=manage_leaves&status=Rejected"><button>Rejected</button></a>
                <a href="admin.php?page=manage_leaves"><button>All</button></a>
            </div>
        </div>

        <!-- TABLE -->
        <div class="leave-details">
            <div class="leave-manage-list-table title">
                <b>S No.</b>
                <b>Emp ID</b>
                <b>Name</b>
                <b>Leave Type</b>
                <b>Department</b>
                <b>Days</b>
                <b>Status</b>
                <b>Action</b>
            </div>

            <?php if ($result->num_rows === 0): ?>
            <p>No leave data found</p>
            <?php else: ?>

            <?php while ($row = $result->fetch_assoc()): ?>

            <div class="leave-manage-list-table">
                <p> <?php echo $count++; ?> </p>
                <p> <?php echo $row['employee_id']; ?> </p>
                <p> <?php echo $row['name']; ?> </p>
                <p> <?php echo $row['leave_type']; ?> </p>
                <p> <?php echo $row['dep_name']; ?> </p>
                <p> <?php echo $row['total_days']; ?> </p>
                <p> <?php echo $row['status']; ?></p>
                <a href="admin.php?page=view_leaves&id=<?php echo $row['id']; ?>">
                    <button class="view-leave-detail">View</button>
                </a>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>