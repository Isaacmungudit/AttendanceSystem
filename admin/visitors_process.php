<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('admin');

$action = $_POST['action'] ?? '';
$adminId = $_SESSION['user_id'];

if ($action === 'check_in') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '') ?: null;
    $idNumber = trim($_POST['id_number'] ?? '') ?: null;
    $purpose = trim($_POST['purpose_of_visit'] ?? '') ?: null;
    $hostId = $_POST['host_employee_id'] ?: null;

    if ($fullName === '') {
        set_flash('error', 'Visitor name is required.');
        header('Location: visitors.php');
        exit;
    }

    // Reuse an existing visitor identity if the ID number matches (repeat visitor);
    // otherwise create a new visitor record.
    $visitorId = null;
    if ($idNumber) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM visitors WHERE id_number = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $idNumber);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($existing) {
            $visitorId = $existing['id'];
        }
    }

    if (!$visitorId) {
        $stmt = mysqli_prepare($conn, "INSERT INTO visitors (full_name, phone, id_number) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sss', $fullName, $phone, $idNumber);
        mysqli_stmt_execute($stmt);
        $visitorId = mysqli_insert_id($conn);
    }

    $now = date('Y-m-d H:i:s');
    $stmt = mysqli_prepare($conn,
        "INSERT INTO visitor_visits (visitor_id, host_employee_id, registered_by, purpose_of_visit, check_in_time)
         VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'iiiss', $visitorId, $hostId, $adminId, $purpose, $now);
    mysqli_stmt_execute($stmt);

    set_flash('success', 'Visitor checked in.');
    header('Location: visitors.php');
    exit;
}

if ($action === 'check_out') {
    $visitId = $_POST['visit_id'] ?? null;

    if (!$visitId || !ctype_digit((string) $visitId)) {
        set_flash('error', 'Invalid visit.');
        header('Location: visitors.php');
        exit;
    }

    $now = date('Y-m-d H:i:s');
    $stmt = mysqli_prepare($conn, "UPDATE visitor_visits SET check_out_time = ? WHERE id = ? AND check_out_time IS NULL");
    mysqli_stmt_bind_param($stmt, 'si', $now, $visitId);
    mysqli_stmt_execute($stmt);

    set_flash('success', 'Visitor checked out.');
    header('Location: visitors.php');
    exit;
}

header('Location: visitors.php');
exit;
