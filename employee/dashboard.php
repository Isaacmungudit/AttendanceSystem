<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('employee');
$userId = $_SESSION['user_id'];

// Active session, if any
$stmt = mysqli_prepare($conn,
    "SELECT a.id, e.event_time AS check_in_time
     FROM attendance a
     JOIN attendance_events e ON e.attendance_id = a.id AND e.event_type = 'check_in'
     WHERE a.user_id = ? AND a.status = 'active'
     ORDER BY a.id DESC LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$active = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Most recent forced logout, to show a one-time notice
$stmt2 = mysqli_prepare($conn,
    "SELECT f.reason, f.forced_at
     FROM attendance a
     JOIN forced_logouts f ON f.attendance_id = a.id
     WHERE a.user_id = ? AND a.status = 'force_closed'
     ORDER BY f.id DESC LIMIT 1");
mysqli_stmt_bind_param($stmt2, 'i', $userId);
mysqli_stmt_execute($stmt2);
$lastForced = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2));

// Recent history — no GPS columns selected; employees don't see location data
$history = mysqli_prepare($conn,
    "SELECT a.id, a.status,
            MAX(CASE WHEN e.event_type='check_in' THEN e.event_time END) AS check_in_time,
            MAX(CASE WHEN e.event_type='check_out' THEN e.event_time END) AS check_out_time
     FROM attendance a
     LEFT JOIN attendance_events e ON e.attendance_id = a.id
     WHERE a.user_id = ?
     GROUP BY a.id
     ORDER BY a.id DESC LIMIT 10");
mysqli_stmt_bind_param($history, 'i', $userId);
mysqli_stmt_execute($history);
$rows = mysqli_stmt_get_result($history);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="brand">Attendance System</div>
        <div>
            <span>Hi, <?= h($_SESSION['full_name']) ?></span>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php render_flash(); ?>

        <?php if ($lastForced && !$active): ?>
            <div class="alert alert-error">
                A supervisor logged you out of your last attendance session on
                <?= h($lastForced['forced_at']) ?>. Reason: "<?= h($lastForced['reason']) ?>"
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Attendance</h2>
            <?php if ($active): ?>
                <p>You checked in at <strong><?= h($active['check_in_time']) ?></strong>. You are currently <span class="badge badge-active">Active</span>.</p>
                <br>
                <button class="btn btn-danger" onclick="captureLocationAndSubmit('../api/checkout.php', 'status-msg')">Check Out</button>
            <?php else: ?>
                <p>You are not currently checked in.</p>
                <br>
                <button class="btn btn-success" onclick="captureLocationAndSubmit('../api/checkin.php', 'status-msg')">Check In</button>
            <?php endif; ?>
            <p class="status-msg" id="status-msg"></p>
            <p class="status-msg">Your device's location is captured on check-in and check-out for verification purposes and is visible only to admins and supervisors.</p>
        </div>

        <div class="card">
            <h3>Recent Attendance History</h3>
            <table>
                <tr><th>Check-in</th><th>Check-out</th><th>Status</th></tr>
                <?php while ($row = mysqli_fetch_assoc($rows)): ?>
                    <tr>
                        <td><?= h($row['check_in_time']) ?></td>
                        <td><?= $row['check_out_time'] ? h($row['check_out_time']) : '—' ?></td>
                        <td>
                            <?php if ($row['status'] === 'active'): ?>
                                <span class="badge badge-active">Active</span>
                            <?php elseif ($row['status'] === 'force_closed'): ?>
                                <span class="badge badge-forced">Force logged out</span>
                            <?php else: ?>
                                <span class="badge badge-completed">Completed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <script src="../assets/js/app.js"></script>
</body>
</html>
