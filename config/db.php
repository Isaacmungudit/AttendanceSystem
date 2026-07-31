<?php
/**
 * Database connection settings for WAMP/XAMPP local environment.
 * Adjust these if your MySQL user/password differ.
 */
if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
}
if (!defined('DB_USER')) {
    define('DB_USER', 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', 'Foodisme109.');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'attendance_system');
}
if (!defined('PORT')) {
    define('PORT', 3300);
}

if (!isset($GLOBALS['conn']) || !($GLOBALS['conn'] instanceof mysqli)) {
    $GLOBALS['conn'] = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, PORT);
}

$conn = $GLOBALS['conn'];


