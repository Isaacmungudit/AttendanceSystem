<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('admin');

$filter = $_GET['filter'] ?? 'active';
$where = $filter === 'all' ? '1=1' : "a.status = 'active'";

$sql = "SELECT a.id, a.status, u.full_name, d.department_name, r.role_name,
               ci.event_time AS check_in_time, ci.latitude AS ci_lat, ci.longitude AS ci_lng, ci.within_geofence AS ci_geo,
               co.event_time AS check_out_time,
               fl.reason AS forced_reason
        FROM attendance a
        JOIN users u ON u.id = a.user_id
        JOIN roles r ON r.id = u.role_id
        LEFT JOIN departments d ON d.id = u.department_id
        LEFT JOIN attendance_events ci ON ci.attendance_id = a.id AND ci.event_type = 'check_in'
        LEFT JOIN attendance_events co ON co.attendance_id = a.id AND co.event_type = 'check_out'
        LEFT JOIN forced_logouts fl ON fl.attendance_id = a.id
        WHERE $where
        ORDER BY a.id DESC
        LIMIT 150";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="brand">Attendance System — Admin</div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="employees.php">Employees</a>
            <a href="identifiers.php">Staff IDs</a>
            <a href="visitors.php">Visitors</a>
            <a href="sites.php">Work Sites</a>
            <span>Hi, <?= h($_SESSION['full_name']) ?></span>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php render_flash(); ?>
        <div class="card">
            <h2>Attendance Records</h2>
            <p style="margin-bottom:12px;">
                <a href="?filter=active" class="btn btn-outline">Currently active</a>
                <a href="?filter=all" class="btn btn-outline">All records</a>
            </p>
            <table>
                <tr>
                    <th>Employee</th><th>Dept</th><th>Check-in</th><th>Check-out</th><th>Location</th><th>Status</th><th>Action</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= h($row['full_name']) ?> <span class="status-msg">(<?= h($row['role_name']) ?>)</span></td>
                        <td><?= h($row['department_name'] ?? '—') ?></td>
                        <td><?= h($row['check_in_time']) ?></td>
                        <td><?= $row['check_out_time'] ? h($row['check_out_time']) : '—' ?></td>
                        <td>
                            <?php if ($row['ci_lat']): ?>
                                <a class="map-link" target="_blank"
                                   href="https://www.google.com/maps?q=<?= urlencode($row['ci_lat']) ?>,<?= urlencode($row['ci_lng']) ?>">
                                   View on map
                                </a>
                                <?php if ($row['ci_geo'] === '0'): ?>
                                    <br><span class="badge badge-flag">Outside site</span>
                                <?php elseif ($row['ci_geo'] === '1'): ?>
                                    <br><span class="badge badge-ok">On site</span>
                                <?php endif; ?>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['status'] === 'active'): ?>
                                <span class="badge badge-active">Active</span>
                            <?php elseif ($row['status'] === 'force_closed'): ?>
                                <span class="badge badge-forced">Force logged out</span>
                            <?php else: ?>
                                <span class="badge badge-completed">Completed</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['status'] === 'active'): ?>
                                <button class="btn btn-danger"
                                    onclick="confirmForceLogout(<?= (int)$row['id'] ?>, '<?= h(addslashes($row['full_name'])) ?>')">
                                    Force Logout
                                </button>
                            <?php elseif ($row['status'] === 'force_closed'): ?>
                                <span class="status-msg">Reason: <?= h($row['forced_reason']) ?></span>
                            <?php else: ?>
                                —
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
