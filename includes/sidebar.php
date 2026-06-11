<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<div class="emp-sidebar">

    <div class="emp-sidebar-options">

        <a href="/ems-php/employee/employee.php?page=dashboard"
            class="emp-sidebar-option <?php if($page=='dashboard') echo 'active'; ?>">
            <i class="fa-solid fa-border-all"></i>
            <p>Dashboard</p>
        </a>

        <a href="/ems-php/employee/employee.php?page=profile"
            class="emp-sidebar-option <?php if($page=='profile') echo 'active'; ?>">
            <i class="fa fa-user"></i>
            <p>My Profile</p>
        </a>

        <a href="/ems-php/employee/employee.php?page=view_leave_history"
            class="emp-sidebar-option <?php if($page=='view_leave_history') echo 'active'; ?>">
            <i class="fa fa-calendar"></i>
            <p>Leaves</p>
        </a>

        <a href="/ems-php/employee/employee.php?page=emp_view_salary"
            class="emp-sidebar-option <?php if($page=='emp_view_salary') echo 'active'; ?>">
            <i class="fa-solid fa-money-bill-wave"></i>
            <p>Salary</p>
        </a>

        <a href="/ems-php/employee/employee.php?page=view_attendance"
            class="emp-sidebar-option <?php if($page=='view_attendance') echo 'active'; ?>">
            <i class="fa fa-file-text"></i>
            <p>Attendance</p>
        </a>

        <a href="/ems-php/employee/employee.php?page=empSettings"
            class="emp-sidebar-option <?php if($page=='empSettings') echo 'active'; ?>">
            <i class="fa fa-cogs"></i>
            <p>Settings</p>
        </a>

    </div>

</div>