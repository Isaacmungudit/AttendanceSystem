<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';

require_role('admin');

$departments = mysqli_query($conn, "SELECT id, department_name FROM departments ORDER BY department_name");

$identifiers = mysqli_query($conn,
    "SELECT ei.staff_id, ei.intended_name, ei.is_used, ei.issued_at, d.department_name, u.full_name AS used_by_name
     FROM employee_identifiers ei
     LEFT JOIN departments d ON d.id = ei.department_id
     LEFT JOIN users u ON u.id = ei.used_by
     ORDER BY ei.issued_at DESC");

$pageTitle = 'Staff IDs';
$pageSubtitle = 'Issue one-time identifiers that gate employee self-registration.';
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
                            <h3 class="card-title">Issue a New Staff ID</h3>
                        </div>
                        <form action="identifiers_process.php" method="POST">
                            <input type="hidden" name="action" value="issue">
                            <div class="card-body">
                                <p class="help-text">
                                    Give the generated ID to the employee. It must be verified before a new employee account can be created.
                                </p>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Staff ID</label>
                                            <input type="text" name="staff_id" class="form-control" required placeholder="e.g. EMP-0002">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Intended For</label>
                                            <input type="text" name="intended_name" class="form-control" placeholder="e.g. Mary Nakato">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Department</label>
                                            <select name="department_id" class="custom-select">
                                                <option value="">None</option>
                                                <?php while ($d = mysqli_fetch_assoc($departments)): ?>
                                                    <option value="<?= (int)$d['id'] ?>"><?= h($d['department_name']) ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-id-badge mr-1"></i> Issue ID
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Issued Staff IDs</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Staff ID</th>
                                            <th>Intended For</th>
                                            <th>Department</th>
                                            <th>Status</th>
                                            <th>Claimed By</th>
                                            <th>Issued</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($identifiers)): ?>
                                            <tr>
                                                <td><strong><?= h($row['staff_id']) ?></strong></td>
                                                <td><?= h($row['intended_name'] ?? 'None') ?></td>
                                                <td><?= h($row['department_name'] ?? 'None') ?></td>
                                                <td>
                                                    <?php if ($row['is_used']): ?>
                                                        <span class="badge badge-primary">Claimed</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-success">Available</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= h($row['used_by_name'] ?? 'Not claimed') ?></td>
                                                <td><?= h($row['issued_at']) ?></td>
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
