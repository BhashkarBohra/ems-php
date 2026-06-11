<?php
session_start();
include('../config/db.php');

if (!isset($role)) {
    $role = 'employee';
}


if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Secure Query
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role=?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        if ($role == "admin") {
            header("Location: ../admin/admin.php");
        } else {
            header("Location: ../employee/employee.php");
        }
        exit();

    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>

    <!-- CSS INCLUDE -->
    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<body>

    <a href="../index.php">
        <button class="login-back">Back</button>
    </a>

    <div class="loginPopup">
        <form method="POST" class="login-form">
            <div class="login-title">
                <h2>
                    <?php echo ucfirst($role); ?> Panel
                </h2>
            </div>
            <?php if(isset($error)) { ?>
            <p class="error">
                <?php echo $error; ?>
            </p>
            <?php } ?>

            <div class="login-popup-inputs">
                <p>Email Address</p>
                <input type="email" name="email" required>
            </div>
            <div class="login-popup-inputs">
                <p>Password</p>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="login">Login</button>
        </form>
    </div>

</body>

</html>