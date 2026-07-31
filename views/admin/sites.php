<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';

require_role('admin');

$sites = mysqli_query($conn, "SELECT * FROM work_sites ORDER BY site_name");

$pageTitle = 'Work Sites';
$pageSubtitle = 'Maintain geofence coordinates for attendance verification.';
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
                            <h3 class="card-title">Add Work Site</h3>
                        </div>
                        <form action="sites_process.php" method="POST">
                            <input type="hidden" name="action" value="add">
                            <div class="card-body">
                                <p class="help-text">
                                    Check-ins are matched against the nearest site and flagged when they fall outside the allowed radius.
                                </p>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Site Name</label>
                                            <input type="text" name="site_name" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Latitude</label>
                                            <input type="text" name="latitude" class="form-control" required placeholder="e.g. 0.313611">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Longitude</label>
                                            <input type="text" name="longitude" class="form-control" required placeholder="e.g. 32.581111">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Radius (meters)</label>
                                            <input type="number" name="radius_meters" class="form-control" value="150" min="1" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-map-marker-alt mr-1"></i> Add Site
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Registered Sites</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Latitude</th>
                                            <th>Longitude</th>
                                            <th>Radius</th>
                                            <th class="text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($s = mysqli_fetch_assoc($sites)): ?>
                                            <tr>
                                                <td><?= h($s['site_name']) ?></td>
                                                <td><?= h($s['latitude']) ?></td>
                                                <td><?= h($s['longitude']) ?></td>
                                                <td><?= h($s['radius_meters']) ?> m</td>
                                                <td class="text-right">
                                                    <form action="sites_process.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this site?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="site_id" value="<?= (int)$s['id'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-trash-alt mr-1"></i> Delete
                                                        </button>
                                                    </form>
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
