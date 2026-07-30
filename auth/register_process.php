<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

$action = $_POST['action'] ?? '';

// -----------------------------------------------------------------
// STEP 1: verify the staff ID exists and hasn't already been claimed
// -----------------------------------------------------------------
if ($action === 'verify_id') {
    $staffId = trim($_POST['staff_id'] ?? '');

    if ($staffId === '') {
        set_flash('error', 'Please enter a staff ID.');
        header('Location: ../register.php');
        exit;
    }

    $stmt = mysqli_prepare($conn, "SELECT id, intended_name, is_used FROM employee_identifiers WHERE staff_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $staffId);
    mysqli_stmt_execute($stmt);
    $identifier = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$identifier) {
        set_flash('error', 'That staff ID was not recognized. Contact the admin if you believe this is an error.');
        header('Location: ../register.php');
        exit;
    }

    if ((int)$identifier['is_used'] === 1) {
        set_flash('error', 'That staff ID has already been used to create an account.');
        header('Location: ../register.php');
        exit;
    }

    // Verified — remember it for step 2, but don't mark it used yet
    $_SESSION['reg_identifier_id'] = $identifier['id'];
    $_SESSION['reg_staff_id'] = $staffId;
    $_SESSION['reg_suggested_name'] = $identifier['intended_name'];

    header('Location: ../register.php');
    exit;
}

// -----------------------------------------------------------------
// Cancel step 2, go back to entering a staff ID
// -----------------------------------------------------------------
if ($action === 'cancel') {
    unset($_SESSION['reg_identifier_id'], $_SESSION['reg_staff_id'], $_SESSION['reg_suggested_name']);
    header('Location: ../register.php');
    exit;
}

// -----------------------------------------------------------------
// STEP 2: create the account, tied to the verified identifier
// -----------------------------------------------------------------
if ($action === 'complete') {
    if (!isset($_SESSION['reg_identifier_id'])) {
        set_flash('error', 'Please verify your staff ID first.');
        header('Location: ../register.php');
        exit;
    }

    $identifierId = $_SESSION['reg_identifier_id'];
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($fullName === '' || $email === '' || strlen($password) < 6) {
        set_flash('error', 'Please fill in all required fields (password min. 6 characters).');
        header('Location: ../register.php');
        exit;
    }

    if ($password !== $passwordConfirm) {
        set_flash('error', 'Passwords do not match.');
        header('Location: ../register.php');
        exit;
    }

    // Re-check the identifier hasn't been claimed by someone else in the meantime
    $stmt = mysqli_prepare($conn, "SELECT is_used, department_id FROM employee_identifiers WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $identifierId);
    mysqli_stmt_execute($stmt);
    $identifier = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$identifier || (int)$identifier['is_used'] === 1) {
        unset($_SESSION['reg_identifier_id'], $_SESSION['reg_staff_id'], $_SESSION['reg_suggested_name']);
        set_flash('error', 'That staff ID is no longer available. Please start again.');
        header('Location: ../register.php');
        exit;
    }

    // Email must be unique
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        set_flash('error', 'An account with that email already exists.');
        header('Location: ../register.php');
        exit;
    }

    $employeeRoleId = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM roles WHERE role_name = 'employee'"))['id'];
    $departmentId = $identifier['department_id'];
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    mysqli_begin_transaction($conn);
    try {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users (employee_identifier_id, full_name, email, password, role_id, department_id, phone)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, 'isssiss', $identifierId, $fullName, $email, $hashedPassword, $employeeRoleId, $departmentId, $phone);
        mysqli_stmt_execute($stmt);
        $newUserId = mysqli_insert_id($conn);

        $now = date('Y-m-d H:i:s');
        $stmt2 = mysqli_prepare($conn, "UPDATE employee_identifiers SET is_used = 1, used_by = ?, used_at = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt2, 'isi', $newUserId, $now, $identifierId);
        mysqli_stmt_execute($stmt2);

        mysqli_commit($conn);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        set_flash('error', 'Something went wrong creating your account. Please try again.');
        header('Location: ../register.php');
        exit;
    }

    unset($_SESSION['reg_identifier_id'], $_SESSION['reg_staff_id'], $_SESSION['reg_suggested_name']);
    set_flash('success', 'Account created successfully. You can now log in.');
    header('Location: ../index.php');
    exit;
}

header('Location: ../register.php');
exit;
