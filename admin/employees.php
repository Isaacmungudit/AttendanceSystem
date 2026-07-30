<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('admin');

$roles = mysqli_query($conn, "SELECT id, role_name FROM roles ORDER BY role_name");
$departments = mysqli_query($conn, "SELECT id, department_name FROM departments ORDER BY department_name");

$users = mysqli_query($conn,
    "SELECT u.id, u.full_name, u.email, u.status, r.role_name, d.department_name
     FROM users u
     JOIN roles r ON r.id = u.role_id
     LEFT JOIN departments d ON d.id = u.department_id
     ORDER BY r.role_name, u.full_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Employees - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="brand">Attendance System — Admin</div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="identifiers.php">Staff IDs</a>
            <a href="attendance.php">Attendance</a>
            <a href="visitors.php">Visitors</a>
            <a href="sites.php">Work Sites</a>
            <span>Hi, <?= h($_SESSION['full_name']) ?></span>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php render_flash(); ?>

        <div class="card">
            <h2>Add User Directly</h2>
            <p class="status-msg" style="margin-bottom:12px;">
                Use this for admin/supervisor accounts. Employees should self-register at
                <code>register.php</code> using a staff ID you issue on the <a href="identifiers.php">Staff IDs</a> page.
            </p>
            <form action="employees_process.php" method="POST">
                <input type="hidden" name="action" value="add">
                <label>Full Name</label>
                <input type="text" name="full_name" required>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Temporary Password</label>
                <input type="text" name="password" required minlength="6" placeholder="min. 6 characters">

                <label>Role</label>
                <select name="role_id" required>
                    <?php while ($r = mysqli_fetch_assoc($roles)): ?>
                        <option value="<?= (int)$r['id'] ?>"><?= h(ucfirst($r['role_name'])) ?></option>
                    <?php endwhile; ?>
                </select>

                <label>Department</label>
                <select name="department_id">
                    <option value="">— none —</option>
                    <?php mysqli_data_seek($departments, 0); while ($d = mysqli_fetch_assoc($departments)): ?>
                        <option value="<?= (int)$d['id'] ?>"><?= h($d['department_name']) ?></option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" class="btn btn-success">Add User</button>
            </form>
        </div>

        <div class="card">
            <h2>All Users</h2>
            <table>
                <tr><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Status</th><th>Action</th></tr>
                <?php while ($u = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?= h($u['full_name']) ?></td>
                        <td><?= h($u['email']) ?></td>
                        <td><?= h(ucfirst($u['role_name'])) ?></td>
                        <td><?= h($u['department_name'] ?? '—') ?></td>
                        <td><?= $u['status'] === 'active' ? '<span class="badge badge-ok">Active</span>' : '<span class="badge badge-forced">Inactive</span>' ?></td>
                        <td>
                            <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <form action="employees_process.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                    <button type="submit" class="btn btn-outline">
                                        <?= $u['status'] === 'active' ? 'Deactivate' : 'Activate' ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="status-msg">(you)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
