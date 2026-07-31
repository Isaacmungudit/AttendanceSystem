<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';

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

$pageTitle = 'Attendance Records';
$pageSubtitle = 'Review sessions, geofence status, and supervisor interventions.';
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
                        <div class="col-sm-4">
                            <div class="float-sm-right">
                                <a href="?filter=active" class="btn btn-sm <?= $filter === 'all' ? 'btn-outline-primary' : 'btn-primary' ?>">Currently active</a>
                                <a href="?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-outline-primary' ?>">All records</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <?php render_flash(); ?>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Attendance Records</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Employee</th>
                                            <th>Dept</th>
                                            <th>Check-in</th>
                                            <th>Check-out</th>
                                            <th>Location</th>
                                            <th>Status</th>
                                            <th class="text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= h($row['full_name']) ?></strong>
                                                    <br><span class="status-msg"><?= h(ucfirst($row['role_name'])) ?></span>
                                                </td>
                                                <td><?= h($row['department_name'] ?? 'None') ?></td>
                                                <td><?= h($row['check_in_time'] ?? 'Pending') ?></td>
                                                <td><?= $row['check_out_time'] ? h($row['check_out_time']) : '<span class="status-msg">Not checked out</span>' ?></td>
                                                <td>
                                                    <?php if ($row['ci_lat']): ?>
                                                        <a class="map-link" target="_blank" rel="noopener"
                                                           href="https://www.google.com/maps?q=<?= urlencode($row['ci_lat']) ?>,<?= urlencode($row['ci_lng']) ?>">
                                                            <i class="fas fa-map-marker-alt mr-1"></i> View map
                                                        </a>
                                                        <?php if ((string)$row['ci_geo'] === '0'): ?>
                                                            <br><span class="badge badge-warning">Outside site</span>
                                                        <?php elseif ((string)$row['ci_geo'] === '1'): ?>
                                                            <br><span class="badge badge-success">On site</span>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="status-msg">No GPS</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($row['status'] === 'active'): ?>
                                                        <span class="badge badge-success">Active</span>
                                                    <?php elseif ($row['status'] === 'force_closed'): ?>
                                                        <span class="badge badge-danger">Force logged out</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-primary">Completed</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-right">
                                                    <?php if ($row['status'] === 'active'): ?>
                                                        <button class="btn btn-sm btn-outline-danger"
                                                            onclick='confirmForceLogout(<?= (int)$row['id'] ?>, <?= json_encode($row['full_name'], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                                            <i class="fas fa-user-times mr-1"></i> Force Logout
                                                        </button>
                                                    <?php elseif ($row['status'] === 'force_closed'): ?>
                                                        <span class="status-msg">Reason: <?= h($row['forced_reason']) ?></span>
                                                    <?php else: ?>
                                                        <span class="status-msg">No action</span>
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
