<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';

require_role('admin');

$roles = mysqli_query($conn, "SELECT id, role_name FROM roles ORDER BY role_name");
if ($roles === false) {
    die('Unable to load roles: ' . mysqli_error($conn));
}
$departments = mysqli_query($conn, "SELECT id, department_name FROM departments ORDER BY department_name");

$users = mysqli_query(
    $conn,
    "SELECT u.id, u.full_name, u.email, u.status, r.role_name, d.department_name
     FROM users u
     JOIN roles r ON r.id = u.role_id
     LEFT JOIN departments d ON d.id = u.department_id
     ORDER BY r.role_name, u.full_name"
);

$pageTitle = 'Employees';
$pageSubtitle = 'Create internal users and manage account status.';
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
                            <h3 class="card-title">Add User Directly</h3>
                        </div>
                        <form action="employees_process.php" method="POST">
                            <input type="hidden" name="action" value="add">
                            <div class="card-body">
                                <p class="help-text">
                                    Use this for admin and supervisor accounts. Employees should register at
                                    <code>/AttendanceSystem/register.php</code> using an issued staff ID.
                                </p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Full Name</label>
                                            <input type="text" name="full_name" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" name="email" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Temporary Password</label>
                                            <input type="text" name="password" class="form-control" required minlength="6" placeholder="min. 6 characters">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Role</label>
                                            <select name="role_id" class="custom-select" required>
                                                <?php while ($r = mysqli_fetch_assoc($roles)): ?>
                                                    <option value="<?= (int)$r['id'] ?>"><?= h(ucfirst($r['role_name'])) ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Department</label>
                                            <select name="department_id" class="custom-select">
                                                <option value="">None</option>
                                                <?php mysqli_data_seek($departments, 0); ?>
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
                                    <i class="fas fa-user-plus mr-1"></i> Add User
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Users</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Department</th>
                                            <th>Status</th>
                                            <th class="text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($u = mysqli_fetch_assoc($users)): ?>
                                            <tr>
                                                <td><?= h($u['full_name']) ?></td>
                                                <td><?= h($u['email']) ?></td>
                                                <td><?= h(ucfirst($u['role_name'])) ?></td>
                                                <td><?= h($u['department_name'] ?? 'None') ?></td>
                                                <td>
                                                    <?php if ($u['status'] === 'active'): ?>
                                                        <span class="badge badge-success">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-secondary">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-right">
                                                    <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                                                        <form action="employees_process.php" method="POST" class="d-inline">
                                                            <input type="hidden" name="action" value="toggle_status">
                                                            <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                                <?= $u['status'] === 'active' ? 'Deactivate' : 'Activate' ?>
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <span class="status-msg">(you)</span>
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
