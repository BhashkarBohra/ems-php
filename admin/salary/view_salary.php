<?php
include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// Get filters
$employeeId = $_GET['employee_id'] ?? '';
$month = $_GET['month'] ?? '';

// Base query
$query = "SELECT salary.*, 
                 employees.employee_id AS emp_code, 
                 users.name,
                 DATE_FORMAT(salary.pay_date, '%M') AS pay_month
          FROM salary
          JOIN employees ON salary.employee_id = employees.id
          JOIN users ON employees.user_id = users.id
          WHERE 1";

$params = [];
$types = "";

// Employee filter
if (!empty($employeeId)) {
    $query .= " AND employees.employee_id LIKE ?";
    $params[] = "%$employeeId%";
    $types .= "s";
}

// Month filter
if (!empty($month)) {
    $query .= " AND MONTH(salary.pay_date) = ?";
    $params[] = $month;
    $types .= "i";
}

$query .= " ORDER BY salary.id DESC";

// Prepare statement
$stmt = mysqli_prepare($conn, $query);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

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
    <link rel="stylesheet" href="../assets/css/salary.css">
</head>

<body>

    <div class="salary-History">

        <div class="title">
            <h3>Salary History</h3>
        </div>

        <!-- SEARCH + FILTER -->
        <div class="view-salary-history-top">

            <form method="GET" action="admin.php">
                <input type="hidden" name="page" value="view_salary">

                <input type="text" name="employee_id" placeholder="Search By Emp ID" value="<?php echo $employeeId; ?>">

                <select name="month">
                    <option value="">All Months</option>
                    <?php
            $months = [
                "1"=>"Jan","2"=>"Feb","3"=>"Mar","4"=>"Apr",
                "5"=>"May","6"=>"Jun","7"=>"Jul","8"=>"Aug",
                "9"=>"Sep","10"=>"Oct","11"=>"Nov","12"=>"Dec"
            ];

            foreach ($months as $num => $name) {
                $selected = ($month == $num) ? "selected" : "";
                echo "<option value='$num' $selected>$name</option>";
            }
            ?>
                </select>

                <button type="submit">Filter</button>
            </form>

        </div>

        <div class="salary-details">

            <!-- HEADER -->
            <div class="view-salary-list-table title">
                <b>S No.</b>
                <b>Emp ID</b>
                <b>Name</b>
                <b>Salary</b>
                <b>Allowance</b>
                <b>Deduction</b>
                <b>Total</b>
                <b>Month</b>
                <b>Pay Date</b>
            </div>

            <!-- DATA -->
            <?php if (mysqli_num_rows($result) == 0) { ?>
            <p>No salary records found</p>
            <?php } else { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="view-salary-list-table">
                <p>
                    <?= $count++ ?>
                </p>
                <p>
                    <?= $row['emp_code'] ?>
                </p>
                <p>
                    <?= $row['name'] ?>
                </p>
                <p>
                    <?= $row['basic_salary'] ?>
                </p>
                <p>
                    <?= $row['allowances'] ?>
                </p>
                <p>
                    <?= $row['deductions'] ?>
                </p>
                <p>
                    <?= $row['net_salary'] ?>
                </p>
                <p>
                    <?= $row['pay_month'] ?>
                </p>
                <p>
                    <?= date("d-m-Y", strtotime($row['pay_date'])) ?>
                </p>
            </div>
            <?php } ?>

            <?php } ?>

        </div>
    </div>

</body>

</html>