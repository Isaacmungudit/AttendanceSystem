<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    set_flash('error', 'Please enter both email and password.');
    header('Location: /AttendanceSystem/');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT u.id, u.full_name, u.password, r.role_name AS role, u.status
                                FROM users u JOIN roles r ON r.id = u.role_id
                                WHERE u.email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('error', 'Invalid email or password.');
    header('Location: /AttendanceSystem/');
    exit;
}

if ($user['status'] !== 'active') {
    set_flash('error', 'Your account has been deactivated. Contact the administrator.');
    header('Location: /AttendanceSystem/');
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['role'] = $user['role'];

redirect_to_dashboard();
