<?php
include('../includes/session.php');

// user check (safe fallback)
$userName = isset($_SESSION['name']) ? $_SESSION['name'] : "User";
$role = isset($_SESSION['role']) ? $_SESSION['role'] : "";
?>

<div class="new-navbar">

    <!-- LEFT SIDE -->
    <div class="new-navbar-left">
        <h1 class="logo">WorkFlowy.</h1>

        <p>
            Hello, <?php echo htmlspecialchars($userName); ?>
        </p>
    </div>

    <!-- RIGHT SIDE -->
    <div class="new-navbar-right">

        <form method="POST" action="/ems-php/auth/logout.php"
            onsubmit="return confirm('Are you sure you want to logout ?');">
            <button type="submit" class="logout-btn">Logout</button>
        </form>

    </div>

</div>