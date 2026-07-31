<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';

require_role('admin');

$employeeCount = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) c FROM users u JOIN roles r ON r.id=u.role_id WHERE r.role_name='employee' AND u.status='active'"
))['c'];
$activeNow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM attendance WHERE status='active'"))['c'];
$visitorsToday = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM visitor_visits WHERE DATE(check_in_time) = CURDATE()"))['c'];
$forcedTotal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM forced_logouts"))['c'];
$unusedIds = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM employee_identifiers WHERE is_used = 0"))['c'];

$pageTitle = 'Admin Dashboard';
$pageSubtitle = 'Attendance, access, visitor, and site operations at a glance.';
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

                    <div class="row">
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3><?= (int)$employeeCount ?></h3>
                                    <p>Active Employees</p>
                                </div>
                                <div class="icon"><i class="fas fa-users"></i></div>
                                <a href="/AttendanceSystem/views/admin/employees.php" class="small-box-footer">Manage users <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3><?= (int)$activeNow ?></h3>
                                    <p>Checked In Now</p>
                                </div>
                                <div class="icon"><i class="fas fa-clipboard-check"></i></div>
                                <a href="/AttendanceSystem/views/admin/attendance.php" class="small-box-footer">View attendance <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3><?= (int)$visitorsToday ?></h3>
                                    <p>Visitors Today</p>
                                </div>
                                <div class="icon"><i class="fas fa-user-friends"></i></div>
                                <a href="/AttendanceSystem/views/admin/visitors.php" class="small-box-footer">Open visitor log <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3><?= (int)$forcedTotal ?></h3>
                                    <p>Forced Logouts</p>
                                </div>
                                <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                                <a href="/AttendanceSystem/views/admin/attendance.php?filter=all" class="small-box-footer">Audit records <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-secondary"><i class="fas fa-id-card"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Unclaimed Staff IDs</span>
                                    <span class="info-box-number"><?= (int)$unusedIds ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Management Shortcuts</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <a class="quick-action" href="/AttendanceSystem/views/admin/employees.php">
                                        <span class="quick-action-icon bg-info"><i class="fas fa-users"></i></span>
                                        <span>
                                            <span class="quick-action-title">Employees and users</span>
                                            <span class="quick-action-copy">Create admin or supervisor users and manage account status.</span>
                                        </span>
                                    </a>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <a class="quick-action" href="/AttendanceSystem/views/admin/identifiers.php">
                                        <span class="quick-action-icon bg-success"><i class="fas fa-id-badge"></i></span>
                                        <span>
                                            <span class="quick-action-title">Issue staff IDs</span>
                                            <span class="quick-action-copy">Pre-authorize employees before they self-register.</span>
                                        </span>
                                    </a>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <a class="quick-action" href="/AttendanceSystem/views/admin/attendance.php">
                                        <span class="quick-action-icon bg-primary"><i class="fas fa-clock"></i></span>
                                        <span>
                                            <span class="quick-action-title">Attendance records</span>
                                            <span class="quick-action-copy">Review check-ins, geofence flags, and force logout history.</span>
                                        </span>
                                    </a>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                                    <a class="quick-action" href="/AttendanceSystem/views/admin/visitors.php">
                                        <span class="quick-action-icon bg-warning"><i class="fas fa-user-friends"></i></span>
                                        <span>
                                            <span class="quick-action-title">Visitor log</span>
                                            <span class="quick-action-copy">Check visitors in and out from one front-desk view.</span>
                                        </span>
                                    </a>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <a class="quick-action" href="/AttendanceSystem/views/admin/sites.php">
                                        <span class="quick-action-icon bg-danger"><i class="fas fa-map-marker-alt"></i></span>
                                        <span>
                                            <span class="quick-action-title">Work sites</span>
                                            <span class="quick-action-copy">Configure geofence coordinates and allowed radius.</span>
                                        </span>
                                    </a>
                                </div>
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
