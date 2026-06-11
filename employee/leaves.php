<?php
include('../includes/session.php');
include('../includes/emp_auth_check.php');
include('../config/db.php');

$userId = $_SESSION['user_id'];

// Get employee id from users table
$query = "SELECT employees.id FROM employees 
          WHERE user_id = '$userId'";

$result = mysqli_query($conn, $query);
$emp = mysqli_fetch_assoc($result);

$employee_id = $emp['id'];

$message = "";

if (isset($_POST['apply_leave'])) {

    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];

    $sql = "INSERT INTO leaves 
    (employee_id, leave_type, start_date, end_date, reason, status)
    VALUES 
    ('$employee_id', '$leave_type', '$start_date', '$end_date', '$reason', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        $message = "Leave applied successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/leave.css">
</head>

<body>

    <div class="add-leave">

        <div class="add-leave-container">

            <h3>Apply for Leave</h3>

            <?php if ($message != "") { ?>
            <p style="color:green; text-align:center;">
                <?php echo $message; ?>
            </p>
            <?php } ?>

            <form method="POST">

                <div class="leave-form-container">

                    <!-- Leave Type -->
                    <div>
                        <p>Leave Type</p>
                        <select name="leave_type" required>
                            <option value="">Select Type</option>
                            <option value="Sick Leave">Sick Leave</option>
                            <option value="Casual Leave">Casual Leave</option>
                            <option value="Annual Leave">Annual Leave</option>
                        </select>
                    </div>

                    <!-- Dates -->
                    <div class="leave-dates">

                        <div>
                            <p>Start Date</p>
                            <input type="date" name="start_date" required>
                        </div>

                        <div>
                            <p>End Date</p>
                            <input type="date" name="end_date" required>
                        </div>

                    </div>

                    <!-- Reason -->
                    <div>
                        <p>Reason</p>
                        <textarea name="reason" rows="4" required></textarea>
                    </div>

                </div>

                <button type="submit" name="apply_leave">Apply Leave</button>

            </form>

        </div>

    </div>

</body>

</html>