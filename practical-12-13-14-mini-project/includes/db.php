<?php
// Database connection. Defaults match XAMPP/WAMP; change if yours differ.
$host = 'localhost';
$user = 'root';
$pass = '';
$name = 'department_db';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $name);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Database connection failed. Check includes/db.php and that database.sql was imported.');
}

require_once __DIR__ . '/helpers.php';
