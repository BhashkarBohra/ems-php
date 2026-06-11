<?php

include('../includes/session.php');
include('../includes/admin_auth_check.php');
include('../config/db.php');

$message = "";

// CURRENT USER ID 
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $oldPassword = $_POST['oldPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    // PASSWORD MATCH CHECK
    if ($newPassword !== $confirmPassword) {
        $message = "Password not matched";
    } else {

        // FETCH CURRENT PASSWORD
        $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // VERIFY OLD PASSWORD
        if (!password_verify($oldPassword, $user['password'])) {
            $message = "Old password is incorrect";
        } else {

            // HASH NEW PASSWORD
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            // UPDATE PASSWORD
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $hashedPassword, $user_id);

            if ($stmt->execute()) {
                header("Location: admin.php?page=adminDashboard");
                exit();
            } else {
                $message = "Error updating password";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="../assets/css/setting.css">
</head>

<body>
    <div class="setting">
        <div class="setting-container">
            <form method="POST" class="setting-form">
                <div class="setting-title">
                    <h3>Change Password</h3>
                </div>
                <?php if (!empty($message)): ?>
                    <p style="color:red; text-align:center;"><?php echo $message; ?></p>
                <?php endif; ?>
                <div class="setting-inputs">
                    <p>Old Password</p>
                    <input type="password" name="oldPassword" placeholder="Enter Password" required>
                </div>
                <div class="setting-inputs">
                    <p>New Password</p>
                    <input type="password" name="newPassword" placeholder="Enter New Password" required>
                </div>
                <div class="setting-inputs">
                    <p>Confirm Password</p>
                    <input type="password" name="confirmPassword" placeholder="Confirm Password" required>
                </div>
                <button type="submit">Change Password</button>
            </form>
        </div>
    </div>
</body>
</html>