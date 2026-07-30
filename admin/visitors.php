<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Log - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="brand">Attendance System — Admin</div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="employees.php">Employees</a>
            <a href="identifiers.php">Staff IDs</a>
            <a href="attendance.php">Attendance</a>
            <a href="sites.php">Work Sites</a>
            <span>Hi, <?= h($_SESSION['full_name']) ?></span>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php render_flash(); ?>

        <div class="card">
            <h2>Register a Visitor</h2>
            <form action="visitors_process.php" method="POST">
                <input type="hidden" name="action" value="check_in">
                <label>Full Name</label>
                <input type="text" name="full_name" required>

                <label>Phone</label>
                <input type="text" name="phone">

                <label>ID / National ID Number (optional)</label>
                <input type="text" name="id_number">

                <label>Purpose of Visit</label>
                <input type="text" name="purpose_of_visit" placeholder="e.g. Delivery, Meeting, Interview">

                <label>Here to See (optional)</label>
                <select name="host_employee_id">
                    <option value="">— not specified —</option>
                    <?php while ($e = mysqli_fetch_assoc($employees)): ?>
                        <option value="<?= (int)$e['id'] ?>"><?= h($e['full_name']) ?></option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" class="btn btn-success">Check In Visitor</button>
            </form>
        </div>

        <div class="card">
            <h2>Visitor Log</h2>
            <table>
                <tr><th>Visitor</th><th>Phone</th><th>Purpose</th><th>Host</th><th>Check-in</th><th>Check-out</th><th>Action</th></tr>
                <?php while ($v = mysqli_fetch_assoc($visits)): ?>
                    <tr>
                        <td><?= h($v['visitor_name']) ?></td>
                        <td><?= h($v['phone'] ?? '—') ?></td>
                        <td><?= h($v['purpose_of_visit'] ?? '—') ?></td>
                        <td><?= h($v['host_name'] ?? '—') ?></td>
                        <td><?= h($v['check_in_time']) ?></td>
                        <td><?= $v['check_out_time'] ? h($v['check_out_time']) : '—' ?></td>
                        <td>
                            <?php if (!$v['check_out_time']): ?>
                                <form action="visitors_process.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="check_out">
                                    <input type="hidden" name="visit_id" value="<?= (int)$v['id'] ?>">
                                    <button type="submit" class="btn btn-outline">Check Out</button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
