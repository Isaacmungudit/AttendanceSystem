<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('admin');

$departments = mysqli_query($conn, "SELECT id, department_name FROM departments ORDER BY department_name");

$identifiers = mysqli_query($conn,
    "SELECT ei.staff_id, ei.intended_name, ei.is_used, ei.issued_at, d.department_name, u.full_name AS used_by_name
     FROM employee_identifiers ei
     LEFT JOIN departments d ON d.id = ei.department_id
     LEFT JOIN users u ON u.id = ei.used_by
     ORDER BY ei.issued_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff IDs - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="brand">Attendance System — Admin</div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="employees.php">Employees</a>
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
            <h2>Issue a New Staff ID</h2>
            <p class="status-msg" style="margin-bottom:12px;">
                Give the generated ID to the employee. They'll enter it at registration to prove they're
                a real employee before they can create a login — this is what keeps outsiders out.
            </p>
            <form action="identifiers_process.php" method="POST">
                <input type="hidden" name="action" value="issue">
                <label>Staff ID</label>
                <input type="text" name="staff_id" required placeholder="e.g. EMP-0002">

                <label>Intended For (optional, for your reference)</label>
                <input type="text" name="intended_name" placeholder="e.g. Mary Nakato">

                <label>Department</label>
                <select name="department_id">
                    <option value="">— none —</option>
                    <?php while ($d = mysqli_fetch_assoc($departments)): ?>
                        <option value="<?= (int)$d['id'] ?>"><?= h($d['department_name']) ?></option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" class="btn btn-success">Issue ID</button>
            </form>
        </div>

        <div class="card">
            <h2>Issued Staff IDs</h2>
            <table>
                <tr><th>Staff ID</th><th>Intended For</th><th>Department</th><th>Status</th><th>Claimed By</th></tr>
                <?php while ($row = mysqli_fetch_assoc($identifiers)): ?>
                    <tr>
                        <td><?= h($row['staff_id']) ?></td>
                        <td><?= h($row['intended_name'] ?? '—') ?></td>
                        <td><?= h($row['department_name'] ?? '—') ?></td>
                        <td>
                            <?php if ($row['is_used']): ?>
                                <span class="badge badge-completed">Claimed</span>
                            <?php else: ?>
                                <span class="badge badge-ok">Available</span>
                            <?php endif; ?>
                        </td>
                        <td><?= h($row['used_by_name'] ?? '—') ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
