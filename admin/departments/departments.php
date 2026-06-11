<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

// DELETE LOGIC
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    $stmt = $conn->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: admin.php?page=departments");
    exit();
}

// SEARCH
$search = $_GET['search'] ?? '';

// QUERY
$stmt = $conn->prepare("SELECT * FROM departments WHERE dep_name LIKE ?");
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
    <link rel="stylesheet" href="../assets/css/departments.css">
</head>

<body>
    <div class="departments">
        <div class="title">
            <h3>Manage Departments</h3>
        </div>

        <div class="departments-top">
            <form method="GET" action="admin.php">
                <input type="hidden" name="page" value="departments">
                <input type="text" name="search" placeholder="Search By Dep Name">
                <button type="submit">Search</button>
            </form>
            <a href="admin.php?page=add_department">
                <button>Add new Department</button>
            </a>
        </div>

        <!-- Table -->
        <div class="departments-details">

            <div class="list-table-format title">
                <b>S No.</b>
                <b>Department Name</b>
                <b>Action</b>
            </div>

            <?php if ($result->num_rows == 0): ?>
            <p>There are no departments to display</p>
            <?php else: ?>

            <?php while ($dep = $result->fetch_assoc()): ?>
            <div class="list-table-format">
                <p>
                    <?php echo $count++; ?>
                </p>
                <p>
                    <?php echo htmlspecialchars($dep['dep_name']); ?>
                </p>

                <div class="dep-action">
                    <a href="admin.php?page=edit_department&id=<?php echo $dep['id']; ?>">
                        <button class="dep-edit">Edit</button>
                    </a>
                    <a href="admin.php?page=departments&delete_id=<?php echo $dep['id']; ?>"
                        onclick="return confirm('Are you sure you want to delete this department?')">
                        <button class="dep-delete">Delete</button>
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>