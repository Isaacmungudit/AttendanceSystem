<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db.php';

if (is_logged_in()) {
    redirect_to_dashboard();
}

$verified = isset($_SESSION['reg_identifier_id']);
$pageTitle = 'Employee Registration';
?>
<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<body class="hold-transition register-page">
    <div class="register-box">
        <div class="register-logo">
            <a href="/AttendanceSystem/">
                <span class="login-brand-icon"><i class="fas fa-id-card"></i></span>Employee Access
            </a>
        </div>

        <div class="card card-outline card-success">
            <div class="card-body register-card-body">
                <?php render_flash(); ?>

                <?php if (!$verified): ?>
                    <p class="login-box-msg">
                        Step 1 of 2: enter the staff ID issued by the administrator.
                    </p>
                    <form action="/AttendanceSystem/auth/register_process.php" method="POST">
                        <input type="hidden" name="action" value="verify_id">
                        <div class="input-group mb-3">
                            <input type="text" name="staff_id" class="form-control" placeholder="Staff ID, e.g. EMP-0001" required autofocus>
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-id-badge"></span></div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-check-circle mr-1"></i> Verify Staff ID
                        </button>
                    </form>
                <?php else: ?>
                    <p class="login-box-msg">
                        Step 2 of 2: staff ID <strong><?= h($_SESSION['reg_staff_id']) ?></strong> verified.
                    </p>
                    <form action="/AttendanceSystem/auth/register_process.php" method="POST">
                        <input type="hidden" name="action" value="complete">

                        <div class="input-group mb-3">
                            <input type="text" name="full_name" class="form-control" placeholder="Full name" required value="<?= h($_SESSION['reg_suggested_name'] ?? '') ?>">
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-user"></span></div>
                            </div>
                        </div>

                        <div class="input-group mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                            </div>
                        </div>

                        <div class="input-group mb-3">
                            <input type="text" name="phone" class="form-control" placeholder="Phone">
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-phone"></span></div>
                            </div>
                        </div>

                        <div class="input-group mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password, min. 6 characters" required minlength="6">
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-lock"></span></div>
                            </div>
                        </div>

                        <div class="input-group mb-3">
                            <input type="password" name="password_confirm" class="form-control" placeholder="Confirm password" required minlength="6">
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-lock"></span></div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-user-plus mr-1"></i> Create Account
                        </button>
                    </form>

                    <form action="/AttendanceSystem/auth/register_process.php" method="POST" class="mt-2">
                        <input type="hidden" name="action" value="cancel">
                        <button type="submit" class="btn btn-outline-secondary btn-block">Use a different staff ID</button>
                    </form>
                <?php endif; ?>

                <p class="mb-0 mt-3 text-center">
                    <a href="/AttendanceSystem/">Back to login</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
