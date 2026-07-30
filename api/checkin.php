<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

if (!is_logged_in() || $_SESSION['role'] !== 'employee') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$userId = $_SESSION['user_id'];
$lat = $_POST['lat'] ?? null;
$lng = $_POST['lng'] ?? null;

if ($lat === null || $lng === null || !is_numeric($lat) || !is_numeric($lng)) {
    echo json_encode(['success' => false, 'message' => 'Valid GPS coordinates are required.']);
    exit;
}

// Prevent double check-in: reject if an active session already exists
$check = mysqli_prepare($conn, "SELECT id FROM attendance WHERE user_id = ? AND status = 'active' LIMIT 1");
mysqli_stmt_bind_param($check, 'i', $userId);
mysqli_stmt_execute($check);
if (mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
    echo json_encode(['success' => false, 'message' => 'You are already checked in.']);
    exit;
}

$geo = check_geofence($conn, $lat, $lng);
$withinGeofence = $geo['within_geofence'] === null ? null : ($geo['within_geofence'] ? 1 : 0);
$siteId = $geo['site_id'];
$now = date('Y-m-d H:i:s');

mysqli_begin_transaction($conn);
try {
    // Create the session
    $stmt = mysqli_prepare($conn, "INSERT INTO attendance (user_id, site_id, status) VALUES (?, ?, 'active')");
    mysqli_stmt_bind_param($stmt, 'ii', $userId, $siteId);
    mysqli_stmt_execute($stmt);
    $attendanceId = mysqli_insert_id($conn);

    // Record the check-in event with GPS
    $stmt2 = mysqli_prepare(
        $conn,
        "INSERT INTO attendance_events (attendance_id, event_type, event_time, latitude, longitude, within_geofence)
         VALUES (?, 'check_in', ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt2, 'isddi', $attendanceId, $now, $lat, $lng, $withinGeofence);
    mysqli_stmt_execute($stmt2);

    mysqli_commit($conn);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => 'Could not check in. Please try again.']);
    exit;
}

$message = 'Checked in successfully at ' . $now . '.';
if ($withinGeofence === 0) {
    $message .= ' Note: your location appears outside the registered work site.';
}

echo json_encode(['success' => true, 'message' => $message]);
