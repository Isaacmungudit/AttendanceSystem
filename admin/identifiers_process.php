<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('admin');

$action = $_POST['action'] ?? '';

if ($action === 'issue') {
    $staffId = trim($_POST['staff_id'] ?? '');
    $intendedName = trim($_POST['intended_name'] ?? '') ?: null;
    $departmentId = $_POST['department_id'] ?: null;
    $adminId = $_SESSION['user_id'];

    if ($staffId === '') {
        set_flash('error', 'Please enter a staff ID.');
        header('Location: identifiers.php');
        exit;
    }

    $check = mysqli_prepare($conn, "SELECT id FROM employee_identifiers WHERE staff_id = ? LIMIT 1");
    mysqli_stmt_bind_param($check, 's', $staffId);
    mysqli_stmt_execute($check);
    if (mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
        set_flash('error', 'That staff ID has already been issued.');
        header('Location: identifiers.php');
        exit;
    }

    $stmt = mysqli_prepare($conn,
        "INSERT INTO employee_identifiers (staff_id, intended_name, department_id, issued_by) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssii', $staffId, $intendedName, $departmentId, $adminId);
    mysqli_stmt_execute($stmt);

    set_flash('success', 'Staff ID issued. Give "' . $staffId . '" to the employee to register with.');
    header('Location: identifiers.php');
    exit;
}

header('Location: identifiers.php');
exit;
