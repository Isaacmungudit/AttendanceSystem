<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';

require_role('supervisor');

$activeCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM attendance WHERE status='active'"))['c'];
$flaggedCount = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM attendance a
     JOIN attendance_events e ON e.attendance_id = a.id AND e.event_type = 'check_in'
     WHERE a.status='active' AND e.within_geofence = 0"))['c'];
$forcedToday = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM forced_logouts WHERE DATE(forced_at) = CURDATE()"))['c'];

$pageTitle = 'Supervisor Dashboard';
$pageSubtitle = 'Monitor live attendance and resolve off-site exceptions.';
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
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3><?= (int)$activeCount ?></h3>
                                    <p>Employees Checked In</p>
                                </div>
                                <div class="icon"><i class="fas fa-clipboard-check"></i></div>
                                <a href="/AttendanceSystem/views/supervisor/attendance.php" class="small-box-footer">View live attendance <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3><?= (int)$flaggedCount ?></h3>
                                    <p>Outside Geofence</p>
                                </div>
                                <div class="icon"><i class="fas fa-map-marked-alt"></i></div>
                                <a href="/AttendanceSystem/views/supervisor/attendance.php" class="small-box-footer">Investigate flags <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3><?= (int)$forcedToday ?></h3>
                                    <p>Forced Logouts Today</p>
                                </div>
                                <div class="icon"><i class="fas fa-user-times"></i></div>
                                <a href="/AttendanceSystem/views/supervisor/attendance.php?filter=all" class="small-box-footer">Review history <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Supervisor Actions</h3>
                        </div>
                        <div class="card-body">
                            <a class="quick-action" href="/AttendanceSystem/views/supervisor/attendance.php">
                                <span class="quick-action-icon bg-primary"><i class="fas fa-clipboard-list"></i></span>
                                <span>
                                    <span class="quick-action-title">Live Attendance</span>
                                    <span class="quick-action-copy">See who is currently checked in, review GPS flags, and force-logout employees when verified off site.</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
    </div>
</body>
</html>
