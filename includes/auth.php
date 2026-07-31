<?php
/**
 * Auth helpers: session bootstrap + role guards.
 * Include this at the TOP of every protected page, before any HTML output.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Is anyone logged in? */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/** Send an unauthenticated user back to the login page. */
function require_login() {
    if (!is_logged_in()) {
        header('Location: /AttendanceSystem/');
        exit;
    }
}

/**
 * Only allow the given role(s) to view this page.
 * Usage: require_role('admin');  or  require_role(['admin','supervisor']);
 */
function require_role($allowed_roles) {
    require_login();
    if (!is_array($allowed_roles)) {
        $allowed_roles = [$allowed_roles];
    }
    if (!in_array($_SESSION['role'], $allowed_roles, true)) {
        http_response_code(403);
        die('Access denied: you do not have permission to view this page.');
    }
}

/** Redirect a freshly logged-in user to their role's dashboard. */
function redirect_to_dashboard() {
    switch ($_SESSION['role']) {
        case 'admin':
            header('Location: /AttendanceSystem/views/admin/dashboard.php');
            break;
        case 'supervisor':
            header('Location: /AttendanceSystem/views/supervisor/dashboard.php');
            break;
        default:
            header('Location: /AttendanceSystem/views/employee/dashboard.php');
    }
    exit;
}
