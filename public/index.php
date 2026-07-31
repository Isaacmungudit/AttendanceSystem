<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db.php';

if (is_logged_in()) {
    redirect_to_dashboard();
}

$pageTitle = 'Login - Attendance System';
?>
<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="/AttendanceSystem/">
                <span class="login-brand-icon"><i class="fas fa-fingerprint"></i></span>Attendance System
            </a>
        </div>

        <div class="card card-outline card-primary">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to manage attendance, visitors, and work-site activity.</p>
                <?php render_flash(); ?>

                <form action="/AttendanceSystem/auth/login_process.php" method="POST">
                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required autofocus>
                        <div class="input-group-append">
                            <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text"><span class="fas fa-lock"></span></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-sign-in-alt mr-1"></i> Sign In
                    </button>
                </form>

                <p class="mb-0 mt-3 text-center">
                    <a href="/AttendanceSystem/register.php">Register with a staff ID</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
