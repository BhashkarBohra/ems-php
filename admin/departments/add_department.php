<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

$dep_name = "";
$description = "";
$message = "";

// FORM SUBMIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $dep_name = trim($_POST['dep_name']);
    $description = trim($_POST['description']);

    if (!empty($dep_name) && !empty($description)) {

        $stmt = $conn->prepare("INSERT INTO departments (dep_name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $dep_name, $description);

        if ($stmt->execute()) {
            header("Location: admin.php?page=departments");
            exit();
        } else {
            $message = "Error adding department";
        }

    } else {
        $message = "All fields are required";
    }
}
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

<div class="add-departments">

    <div class="add-container">
        <h3>Add Department</h3>

        <!-- Error Message -->
        <?php if (!empty($message)): ?>
            <p style="color:red; text-align:center;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST">

            <div>
                <p>Department Name</p>
                <input 
                    type="text" 
                    name="dep_name" 
                    value="<?php echo htmlspecialchars($dep_name); ?>" 
                    placeholder="Enter Dep Name" 
                    required>
            </div>

            <div>
                <p>Description</p>
                <textarea 
                    name="description" 
                    rows="6" 
                    placeholder="Write Description" 
                    required><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <button type="submit" class="add-btn">Add Department</button>

        </form>
    </div>

</div>

</body>

</html>