<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';

require_role('admin');

$employees = mysqli_query($conn,
    "SELECT u.id, u.full_name FROM users u
     JOIN roles r ON r.id = u.role_id
     WHERE r.role_name IN ('employee','supervisor') AND u.status = 'active'
     ORDER BY u.full_name");

$visits = mysqli_query($conn,
    "SELECT vv.id, vv.check_in_time, vv.check_out_time, vv.purpose_of_visit,
            v.full_name AS visitor_name, v.phone, v.id_number,
            host.full_name AS host_name, reg.full_name AS registered_by_name
     FROM visitor_visits vv
     JOIN visitors v ON v.id = vv.visitor_id
     LEFT JOIN users host ON host.id = vv.host_employee_id
     JOIN users reg ON reg.id = vv.registered_by
     ORDER BY vv.id DESC LIMIT 100");

$pageTitle = 'Visitors';
$pageSubtitle = 'Register guests and keep a clear visitor trail.';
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

                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Register a Visitor</h3>
                        </div>
                        <form action="visitors_process.php" method="POST">
                            <input type="hidden" name="action" value="check_in">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Full Name</label>
                                            <input type="text" name="full_name" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Phone</label>
                                            <input type="text" name="phone" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>ID / National ID Number</label>
                                            <input type="text" name="id_number" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Purpose of Visit</label>
                                            <input type="text" name="purpose_of_visit" class="form-control" placeholder="e.g. Delivery, meeting, interview">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Here to See</label>
                                            <select name="host_employee_id" class="custom-select">
                                                <option value="">Not specified</option>
                                                <?php while ($e = mysqli_fetch_assoc($employees)): ?>
                                                    <option value="<?= (int)$e['id'] ?>"><?= h($e['full_name']) ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-user-check mr-1"></i> Check In Visitor
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Visitor Log</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Visitor</th>
                                            <th>Phone</th>
                                            <th>Purpose</th>
                                            <th>Host</th>
                                            <th>Check-in</th>
                                            <th>Check-out</th>
                                            <th class="text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($v = mysqli_fetch_assoc($visits)): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= h($v['visitor_name']) ?></strong>
                                                    <?php if ($v['id_number']): ?>
                                                        <br><span class="status-msg"><?= h($v['id_number']) ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= h($v['phone'] ?? 'None') ?></td>
                                                <td><?= h($v['purpose_of_visit'] ?? 'None') ?></td>
                                                <td><?= h($v['host_name'] ?? 'Not specified') ?></td>
                                                <td><?= h($v['check_in_time']) ?></td>
                                                <td><?= $v['check_out_time'] ? h($v['check_out_time']) : '<span class="badge badge-success">Inside</span>' ?></td>
                                                <td class="text-right">
                                                    <?php if (!$v['check_out_time']): ?>
                                                        <form action="visitors_process.php" method="POST" class="d-inline">
                                                            <input type="hidden" name="action" value="check_out">
                                                            <input type="hidden" name="visit_id" value="<?= (int)$v['id'] ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                                <i class="fas fa-sign-out-alt mr-1"></i> Check Out
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <span class="status-msg">Completed</span>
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
