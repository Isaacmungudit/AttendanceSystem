<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// already logged in? go straight to dashboard
if (is_logged_in()) {
    redirect_to_dashboard();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Attendance Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="card login-box">
            <h2>Attendance System</h2>
            <p style="margin-bottom:16px;color:#6b7280;font-size:14px;">Sign in to continue</p>
            <?php render_flash(); ?>
            <form action="auth/login_process.php" method="POST">
                <label>Email</label>
                <input type="email" name="email" required autofocus>

                <label>Password</label>
                <input type="password" name="password" required>

                <button type="submit" class="btn" style="width:100%;">Login</button>
            </form>
            <p style="margin-top:16px;font-size:13px;">Employee with a staff ID? <a href="register.php">Register here</a></p>
        </div>
    </div>
</body>
</html>
