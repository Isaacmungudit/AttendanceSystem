<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('admin');

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roleId = $_POST['role_id'] ?? null;
    $departmentId = $_POST['department_id'] ?: null;

    if ($fullName === '' || $email === '' || strlen($password) < 6 || !$roleId) {
        set_flash('error', 'Please fill in all required fields.');
        header('Location: employees.php');
        exit;
    }

    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($check, 's', $email);
    mysqli_stmt_execute($check);
    if (mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
        set_flash('error', 'A user with that email already exists.');
        header('Location: employees.php');
        exit;
    }

    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $stmt = mysqli_prepare($conn,
        "INSERT INTO users (full_name, email, password, role_id, department_id) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sssii', $fullName, $email, $hashed, $roleId, $departmentId);
    mysqli_stmt_execute($stmt);

    set_flash('success', 'User added successfully.');
    header('Location: employees.php');
    exit;
}

if ($action === 'toggle_status') {
    $userId = $_POST['user_id'] ?? null;

    if (!$userId || !ctype_digit((string) $userId) || (int)$userId === (int)$_SESSION['user_id']) {
        set_flash('error', 'Invalid action.');
        header('Location: employees.php');
        exit;
    }

    $stmt = mysqli_prepare($conn, "UPDATE users SET status = IF(status='active','inactive','active') WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);

    set_flash('success', 'User status updated.');
    header('Location: employees.php');
    exit;
}

header('Location: employees.php');
exit;
