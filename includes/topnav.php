<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <span class="nav-link font-weight-semibold"><?= h($pageTitle ?? 'Attendance System') ?></span>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item d-flex align-items-center">
            <span class="mr-3 text-muted">Hi, <?= h($_SESSION['full_name'] ?? 'User') ?></span>
            <a class="btn btn-sm btn-outline-danger" href="/AttendanceSystem/auth/logout.php">
                <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </a>
        </li>
    </ul>
</nav>
