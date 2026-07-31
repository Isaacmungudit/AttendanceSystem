<?php
require_once __DIR__ . '/../vendor/autoload.php';

$_SESSION = [];
session_destroy();

header('Location: /AttendanceSystem/');
exit;
