<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflowy</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
        <div class="navbar">
            <!-- Logo -->
            <img src="assets/images/logo.png" class="logo" alt="Logo">
            <div class="navbar-right">
                <button>Login</button>
                <div class="nav-login-dropdown">
                    <a href="admin/admin.php">
                        <button>Admin</button>
                    </a>
                    <a href="employee/employee.php">
                        <button>Employee</button>
                    </a>
                </div>
            </div>
        </div>

        <div class="home">
            <div class="header-contents">
                <h2>Manage Your global employee data effortlessly</h2>
                <p>
                    Automates various HR tasks, such as recruitment, onboarding, payroll,
                    performance management, and employee engagement.
                </p>
                <div class="login-continue">
                    <a href="admin/admin.php" class="btn">
                        Continue as Admin
                    </a>
                    <a href="employee/employee.php" class="btn">
                        Continue as Employee
                    </a>
                </div>
            </div>
        </div>
    </div>

    </div>
    <div class="app-download" id="app-download">
        <p>
            For Better Experience Download <br>
            Workflowy App
        </p>
        <div class="app-download-platforms">
            <img src="assets/images/play_store.png" alt="Play Store">
            <img src="assets/images/app_store.png" alt="App Store">
        </div>
    </div>

    <?php include('includes/footer.php'); ?>

</body>

</html>