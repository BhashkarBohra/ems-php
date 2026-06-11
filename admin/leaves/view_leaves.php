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

// STATUS UPDATE
if (isset($_POST['status'])) {
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE leaves SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    if ($stmt->execute()) {
        header("Location: admin.php?page=manage_leaves");
        exit();
    }
}

//  FETCH DATA WITH JOIN
$stmt = $conn->prepare("
    SELECT 
        leaves.*,
        employees.employee_id AS emp_id,
        employees.profileImage,
        users.name,
        departments.dep_name
    FROM leaves
    JOIN employees ON leaves.employee_id = employees.id
    JOIN users ON employees.user_id = users.id
    JOIN departments ON employees.department_id = departments.id
    WHERE leaves.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Leave not found";
    exit();
}

$leave = $result->fetch_assoc();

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

    <div class="view-leave-container">

        <h2>Leave Details</h2>

        <div class="view-leave-content">

            <!-- IMAGE -->
            <div>
                <img src="../uploads/<?php echo !empty($leave['profileImage']) ? $leave['profileImage'] : 'default.png'; ?>"
                    alt="Profile">
            </div>


            <div class="leave-info">
                <p><b>Name:</b>
                    <?php echo $leave['name']; ?>
                </p>
                <p><b>Employee ID:</b>
                    <?php echo $leave['emp_id']; ?>
                </p>
                <p><b>Leave Type:</b>
                    <?php echo $leave['leave_type']; ?>
                </p>
                <p><b>Reason:</b>
                    <?php echo $leave['reason']; ?>
                </p>
                <p><b>Department:</b>
                    <?php echo $leave['dep_name']; ?>
                </p>
                <p><b>Start Date::</b>
                    <?php echo $leave['start_date']; ?>
                </p>
                <p><b>End Date:</b>
                    <?php echo $leave['end_date']; ?>
                </p>
                <!-- ACTION -->
            <?php if ($leave['status'] !== 'Pending'): ?>

            <p class="info-action">Action:
                <?php echo $leave['status']; ?>
            <p>

                <?php else: ?>

            <div class="action">
                <p class="info-action">Action:</p>

                <form method="POST">
                    <input type="hidden" name="status" value="Approved">
                    <button type="submit" class="accept">Accept</button>
                </form>

                <form method="POST">
                    <input type="hidden" name="status" value="Rejected">
                    <button type="submit" class="reject">Reject</button>
                </form>
            </div>

            <?php endif; ?>
            </div>
        </div>

    </div>

</body>

</html>