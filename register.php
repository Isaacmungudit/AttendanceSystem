<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect_to_dashboard();
}

// Step 2 becomes available only after a staff ID has been verified this session
$verified = isset($_SESSION['reg_identifier_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Registration</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="card login-box" style="width:400px;">
            <h2>Employee Registration</h2>
            <?php render_flash(); ?>

            <?php if (!$verified): ?>
                <p style="margin-bottom:16px;color:#6b7280;font-size:14px;">
                    Step 1 of 2 — enter the staff ID issued to you by the admin.
                    This confirms you're an actual employee before an account is created.
                </p>
                <form action="auth/register_process.php" method="POST">
                    <input type="hidden" name="action" value="verify_id">
                    <label>Staff ID</label>
                    <input type="text" name="staff_id" placeholder="e.g. EMP-0001" required autofocus>
                    <button type="submit" class="btn" style="width:100%;">Verify ID</button>
                </form>
            <?php else: ?>
                <p style="margin-bottom:16px;color:#6b7280;font-size:14px;">
                    Step 2 of 2 — staff ID <strong><?= h($_SESSION['reg_staff_id']) ?></strong> verified. Complete your account.
                </p>
                <form action="auth/register_process.php" method="POST">
                    <input type="hidden" name="action" value="complete">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required value="<?= h($_SESSION['reg_suggested_name'] ?? '') ?>">

                    <label>Email</label>
                    <input type="email" name="email" required>

                    <label>Phone</label>
                    <input type="text" name="phone">

                    <label>Password</label>
                    <input type="password" name="password" required minlength="6" placeholder="min. 6 characters">

                    <label>Confirm Password</label>
                    <input type="password" name="password_confirm" required minlength="6">

                    <button type="submit" class="btn btn-success" style="width:100%;">Create Account</button>
                </form>
                <form action="auth/register_process.php" method="POST" style="margin-top:8px;">
                    <input type="hidden" name="action" value="cancel">
                    <button type="submit" class="btn btn-outline" style="width:100%;">Use a different staff ID</button>
                </form>
            <?php endif; ?>

            <p style="margin-top:16px;font-size:13px;"><a href="index.php">Back to login</a></p>
        </div>
    </div>
</body>
</html>
