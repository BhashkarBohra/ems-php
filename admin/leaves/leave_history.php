<?php
include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// CHECK ID
if (!isset($_GET['user_id'])) {
    echo "Invalid Request";
    exit();
}

$userId = $_GET['user_id'];

// Get employee id
$query = "SELECT id FROM employees WHERE user_id = '$userId'";
$result = mysqli_query($conn, $query);
$emp = mysqli_fetch_assoc($result);

if (!$emp) {
    echo "Employee not found";
    exit();
}

$employee_id = $emp['id'];

// Fetch leave history
$sql = "SELECT * FROM leaves 
        WHERE employee_id = '$employee_id' 
        ORDER BY start_date DESC";

$result = mysqli_query($conn, $sql);

// Fetch emp name
$newSQL = "SELECT name FROM users WHERE id = '$userId'";
$userResult = mysqli_query($conn, $newSQL);
$userData = mysqli_fetch_assoc($userResult);

$userName = $userData['name'];

$count = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/leaves.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
    <div class="leave-history">
        <h2>Leave History Of <?php echo $userName; ?></h2>
        
        <div class="leave-table">
            <div class="leave-row title">
                <b>S No</b>
                <b>Type</b>
                <b>Start Date</b>
                <b>End Date</b>
                <b>Reason</b>
                <b>Status</b>
            </div>
            <?php if (mysqli_num_rows($result) == 0) { ?>
            <p>No leave records found</p>
            <?php } else { ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="leave-row">
                <p>
                    <?php echo $count++; ?>
                </p>
                <p>
                    <?php echo $row['leave_type']; ?>
                </p>
                <p>
                    <?php echo date("d-m-Y", strtotime($row['start_date'])); ?>
                </p>
                <p>
                    <?php echo date("d-m-Y", strtotime($row['end_date'])); ?>
                </p>
                <p>
                    <?php echo $row['reason']; ?>
                </p>

                <!-- Status with color -->
                <p>
                    <?php
                        if ($row['status'] == 'Approved') {
                            echo "<span style='color:green;font-weight:bold;'>Approved</span>";
                        } elseif ($row['status'] == 'Rejected') {
                            echo "<span style='color:red;font-weight:bold;'>Rejected</span>";
                        } else {
                            echo "<span style='color:orange;font-weight:bold;'>Pending</span>";
                        }
                        ?>
                </p>

            </div>
            <?php } ?>
            <?php } ?>
        </div>
    </div>
</body>
</html>