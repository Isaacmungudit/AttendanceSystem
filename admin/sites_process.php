<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_role('admin');

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $siteName = trim($_POST['site_name'] ?? '');
    $lat = $_POST['latitude'] ?? null;
    $lng = $_POST['longitude'] ?? null;
    $radius = $_POST['radius_meters'] ?? 150;

    if ($siteName === '' || !is_numeric($lat) || !is_numeric($lng)) {
        set_flash('error', 'Please provide a valid site name and coordinates.');
        header('Location: sites.php');
        exit;
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO work_sites (site_name, latitude, longitude, radius_meters) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sddi', $siteName, $lat, $lng, $radius);
    mysqli_stmt_execute($stmt);

    set_flash('success', 'Work site added.');
    header('Location: sites.php');
    exit;
}

if ($action === 'delete') {
    $siteId = $_POST['site_id'] ?? null;

    if ($siteId && ctype_digit((string) $siteId)) {
        $stmt = mysqli_prepare($conn, "DELETE FROM work_sites WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $siteId);
        mysqli_stmt_execute($stmt);
        set_flash('success', 'Work site deleted.');
    }
    header('Location: sites.php');
    exit;
}

header('Location: sites.php');
exit;
