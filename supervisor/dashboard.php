<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('supervisor');

$activeCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM attendance WHERE status='active'"))['c'];
$flaggedCount = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM attendance a
     JOIN attendance_events e ON e.attendance_id = a.id AND e.event_type = 'check_in'
     WHERE a.status='active' AND e.within_geofence = 0"))['c'];
$forcedToday = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM forced_logouts WHERE DATE(forced_at) = CURDATE()"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supervisor Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="brand">Attendance System — Supervisor</div>
        <div>
            <a href="attendance.php">Live Attendance</a>
            <span>Hi, <?= h($_SESSION['full_name']) ?></span>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php render_flash(); ?>
        <div class="grid-stats">
            <div class="stat-box"><div class="num"><?= (int)$activeCount ?></div><div class="label">Employees currently checked in</div></div>
            <div class="stat-box"><div class="num"><?= (int)$flaggedCount ?></div><div class="label">Active check-ins outside geofence</div></div>
            <div class="stat-box"><div class="num"><?= (int)$forcedToday ?></div><div class="label">Forced logouts today</div></div>
        </div>
        <div class="card">
            <h3>What you can do</h3>
            <p>Go to <a href="attendance.php">Live Attendance</a> to see who is currently checked in, view their GPS check-in location on a map, and force-logout anyone you've physically confirmed is not on site despite showing as active.</p>
        </div>
    </div>
</body>
</html>
