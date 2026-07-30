<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('admin');

$employeeCount = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM users u JOIN roles r ON r.id=u.role_id WHERE r.role_name='employee' AND u.status='active'"))['c'];
$activeNow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM attendance WHERE status='active'"))['c'];
$visitorsToday = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM visitor_visits WHERE DATE(check_in_time) = CURDATE()"))['c'];
$forcedTotal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM forced_logouts"))['c'];
$unusedIds = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM employee_identifiers WHERE is_used = 0"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="brand">Attendance System — Admin</div>
        <div>
            <a href="employees.php">Employees</a>
            <a href="identifiers.php">Staff IDs</a>
            <a href="attendance.php">Attendance</a>
            <a href="visitors.php">Visitors</a>
            <a href="sites.php">Work Sites</a>
            <span>Hi, <?= h($_SESSION['full_name']) ?></span>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php render_flash(); ?>
        <div class="grid-stats">
            <div class="stat-box"><div class="num"><?= (int)$employeeCount ?></div><div class="label">Active employees</div></div>
            <div class="stat-box"><div class="num"><?= (int)$activeNow ?></div><div class="label">Checked in right now</div></div>
            <div class="stat-box"><div class="num"><?= (int)$visitorsToday ?></div><div class="label">Visitors today</div></div>
            <div class="stat-box"><div class="num"><?= (int)$forcedTotal ?></div><div class="label">Total forced logouts</div></div>
            <div class="stat-box"><div class="num"><?= (int)$unusedIds ?></div><div class="label">Unclaimed staff IDs</div></div>
        </div>

        <div class="card">
            <h3>Manage</h3>
            <p>
                <a class="btn" href="employees.php">Employees &amp; Users</a>
                <a class="btn" href="identifiers.php">Issue Staff IDs</a>
                <a class="btn" href="attendance.php">Attendance Records</a>
                <a class="btn" href="visitors.php">Visitor Log</a>
                <a class="btn" href="sites.php">Work Sites (Geofence)</a>
            </p>
        </div>
    </div>
</body>
</html>
