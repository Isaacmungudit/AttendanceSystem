<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';

require_role('employee');
$userId = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn,
    "SELECT a.id, e.event_time AS check_in_time
     FROM attendance a
     JOIN attendance_events e ON e.attendance_id = a.id AND e.event_type = 'check_in'
     WHERE a.user_id = ? AND a.status = 'active'
     ORDER BY a.id DESC LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$active = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$stmt2 = mysqli_prepare($conn,
    "SELECT f.reason, f.forced_at
     FROM attendance a
     JOIN forced_logouts f ON f.attendance_id = a.id
     WHERE a.user_id = ? AND a.status = 'force_closed'
     ORDER BY f.id DESC LIMIT 1");
mysqli_stmt_bind_param($stmt2, 'i', $userId);
mysqli_stmt_execute($stmt2);
$lastForced = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2));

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

$pageTitle = 'My Attendance';
$pageSubtitle = 'Check in, check out, and review your recent activity.';
?>
<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php require_once __DIR__ . '/../../includes/topnav.php'; ?>
        <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-8">
                            <h1><?= h($pageTitle) ?></h1>
                            <p><?= h($pageSubtitle) ?></p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <?php render_flash(); ?>

                    <?php if ($lastForced && !$active): ?>
                        <div class="alert alert-warning">
                            A supervisor logged you out of your last attendance session on
                            <?= h($lastForced['forced_at']) ?>. Reason: "<?= h($lastForced['reason']) ?>"
                        </div>
                    <?php endif; ?>

                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Current Session</h3>
                        </div>
                        <div class="card-body">
                            <div class="attendance-hero">
                                <span class="attendance-hero-icon <?= $active ? 'bg-success' : 'bg-secondary' ?>">
                                    <i class="fas <?= $active ? 'fa-user-check' : 'fa-user-clock' ?> fa-lg"></i>
                                </span>
                                <div>
                                    <?php if ($active): ?>
                                        <h4 class="mb-1">You are checked in</h4>
                                        <p class="mb-3">Session started at <strong><?= h($active['check_in_time']) ?></strong>.</p>
                                        <button class="btn btn-danger" onclick="captureLocationAndSubmit('/AttendanceSystem/api/checkout.php', 'status-msg')">
                                            <i class="fas fa-sign-out-alt mr-1"></i> Check Out
                                        </button>
                                    <?php else: ?>
                                        <h4 class="mb-1">You are not checked in</h4>
                                        <p class="mb-3">Start a new attendance session when you are at your work site.</p>
                                        <button class="btn btn-success" onclick="captureLocationAndSubmit('/AttendanceSystem/api/checkin.php', 'status-msg')">
                                            <i class="fas fa-fingerprint mr-1"></i> Check In
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <p class="status-msg mt-3 mb-0" id="status-msg"></p>
                            <p class="status-msg mt-2 mb-0">
                                Your device location is captured on check-in and check-out for verification and is visible only to admins and supervisors.
                            </p>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Attendance History</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Check-in</th>
                                            <th>Check-out</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($rows)): ?>
                                            <tr>
                                                <td><?= h($row['check_in_time'] ?? 'Pending') ?></td>
                                                <td><?= $row['check_out_time'] ? h($row['check_out_time']) : '<span class="status-msg">Not checked out</span>' ?></td>
                                                <td>
                                                    <?php if ($row['status'] === 'active'): ?>
                                                        <span class="badge badge-success">Active</span>
                                                    <?php elseif ($row['status'] === 'force_closed'): ?>
                                                        <span class="badge badge-danger">Force logged out</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-primary">Completed</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
    </div>
</body>
</html>
