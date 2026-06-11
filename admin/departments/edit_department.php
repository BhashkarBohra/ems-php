<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$dep_name = "";
$description = "";
$message = "";

// FETCH EXISTING DATA
if ($id > 0) {
    $stmt = $conn->prepare("SELECT dep_name, description FROM departments WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $dep_name = $row['dep_name'];
        $description = $row['description'];
    } else {
        die("Department not found");
    }
}

// UPDATE DATA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $dep_name = trim($_POST['dep_name']);
    $description = trim($_POST['description']);

    if (!empty($dep_name) && !empty($description)) {

        $stmt = $conn->prepare("UPDATE departments SET dep_name=?, description=? WHERE id=?");
        $stmt->bind_param("ssi", $dep_name, $description, $id);

        if ($stmt->execute()) {
            header("Location: admin.php?page=departments");
            exit();
        } else {
            $message = "Error updating department";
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
        <h3>Edit Department</h3>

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
                    required>
            </div>

            <div>
                <p>Description</p>
                <textarea 
                    name="description" 
                    rows="6" 
                    required><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <button type="submit" class="add-btn">Edit Department</button>

        </form>
    </div>

</div>

</body>

</html>