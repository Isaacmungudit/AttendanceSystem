<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

if (!is_logged_in() || !in_array($_SESSION['role'], ['supervisor', 'admin'], true)) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$attendanceId = $_POST['attendance_id'] ?? null;
$reason = trim($_POST['reason'] ?? '');
$actorId = $_SESSION['user_id'];

if (!$attendanceId || !ctype_digit((string) $attendanceId) || strlen($reason) < 3) {
    echo json_encode(['success' => false, 'message' => 'A valid attendance record and reason (min 3 characters) are required.']);
    exit;
}

$check = mysqli_prepare($conn, "SELECT id FROM attendance WHERE id = ? AND status = 'active' LIMIT 1");
mysqli_stmt_bind_param($check, 'i', $attendanceId);
mysqli_stmt_execute($check);
if (!mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
    echo json_encode(['success' => false, 'message' => 'This attendance record is not currently active.']);
    exit;
}

$now = date('Y-m-d H:i:s');

mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "UPDATE attendance SET status = 'force_closed' WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $attendanceId);
    mysqli_stmt_execute($stmt);

    $stmt2 = mysqli_prepare(
        $conn,
        "INSERT INTO forced_logouts (attendance_id, supervisor_id, reason, forced_at) VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt2, 'iiss', $attendanceId, $actorId, $reason, $now);
    mysqli_stmt_execute($stmt2);

    mysqli_commit($conn);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => 'Could not process the logout. Please try again.']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Employee has been logged out and the reason recorded.']);
