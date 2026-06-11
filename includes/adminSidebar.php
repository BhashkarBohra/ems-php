<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<div class="admin-sidebar">

    <div class="admin-sidebar-options">

        <a href="/ems-php/admin/admin.php?page=adminDashboard"
            class="admin-sidebar-option <?php if($page=='adminDashboard') echo 'active'; ?>">
            <i class="fa-solid fa-border-all"></i>
            <p>Dashboard</p>
        </a>

        <a href="/ems-php/admin/admin.php?page=employeesManagement"
            class="admin-sidebar-option <?php if($page=='employeesManagement') echo 'active'; ?>">
            <i class="fa fa-users"></i>
            <p>Employees</p>
        </a>

        <a href="/ems-php/admin/admin.php?page=departments"
            class="admin-sidebar-option <?php if($page=='departments') echo 'active'; ?>">
            <i class="fa fa-building"></i>
            <p>Departments</p>
        </a>

        <a href="/ems-php/admin/admin.php?page=manage_leaves"
            class="admin-sidebar-option <?php if($page=='manage_leaves') echo 'active'; ?>">
            <i class="fa fa-calendar"></i>
            <p>Leaves</p>
        </a>

        <a href="/ems-php/admin/admin.php?page=add_salary"
            class="admin-sidebar-option <?php if($page=='add_salary') echo 'active'; ?>">
            <i class="fa-solid fa-money-bill-wave"></i>
            <p>Salary</p>
        </a>

        <a href="/ems-php/admin/admin.php?page=attendance"
            class="admin-sidebar-option <?php if($page=='attendance') echo 'active'; ?>">
            <i class="fa fa-calendar-alt"></i>
            <p>Attendance</p>
        </a>

        <a href="/ems-php/admin/admin.php?page=attendance-report"
            class="admin-sidebar-option <?php if($page=='attendance-report') echo 'active'; ?>">
            <i class="fa fa-file-text"></i>
            <p>Attendance Report</p>
        </a>

        <a href="/ems-php/admin/admin.php?page=settings"
            class="admin-sidebar-option <?php if($page=='settings') echo 'active'; ?>">
            <i class="fa fa-cogs"></i>
            <p>Settings</p>
        </a>

    </div>

</div>