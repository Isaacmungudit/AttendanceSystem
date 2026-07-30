<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('admin');

$sites = mysqli_query($conn, "SELECT * FROM work_sites ORDER BY site_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Work Sites - Admin</title>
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
            <a href="visitors.php">Visitors</a>
            <span>Hi, <?= h($_SESSION['full_name']) ?></span>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php render_flash(); ?>

        <div class="card">
            <h2>Add Work Site</h2>
            <p class="status-msg" style="margin-bottom:12px;">
                Any check-in/check-out is matched against the nearest site here to flag whether the
                employee was actually within the allowed radius.
            </p>
            <form action="sites_process.php" method="POST">
                <input type="hidden" name="action" value="add">
                <label>Site Name</label>
                <input type="text" name="site_name" required>

                <label>Latitude</label>
                <input type="text" name="latitude" required placeholder="e.g. 0.313611">

                <label>Longitude</label>
                <input type="text" name="longitude" required placeholder="e.g. 32.581111">

                <label>Geofence Radius (meters)</label>
                <input type="number" name="radius_meters" value="150" required>

                <button type="submit" class="btn btn-success">Add Site</button>
            </form>
        </div>

        <div class="card">
            <h2>Registered Sites</h2>
            <table>
                <tr><th>Name</th><th>Latitude</th><th>Longitude</th><th>Radius (m)</th><th>Action</th></tr>
                <?php while ($s = mysqli_fetch_assoc($sites)): ?>
                    <tr>
                        <td><?= h($s['site_name']) ?></td>
                        <td><?= h($s['latitude']) ?></td>
                        <td><?= h($s['longitude']) ?></td>
                        <td><?= h($s['radius_meters']) ?></td>
                        <td>
                            <form action="sites_process.php" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Delete this site?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="site_id" value="<?= (int)$s['id'] ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
