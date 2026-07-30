<?php
/**
 * Database connection settings for WAMP/XAMPP local environment.
 * Adjust these if your MySQL user/password differ.
 */
// define("DB_HOST", "localhost");
// define("DB_USER", "root");
// define("DB_PASS", "Foodisme109.");          // default XAMPP/WAMP root password is empty
// define("DB_NAME", "attendance_system");
// define("PORT", 3300);
$conn = mysqli_connect("localhost", "root", "Foodisme109.", "attendance_system", 3300);


