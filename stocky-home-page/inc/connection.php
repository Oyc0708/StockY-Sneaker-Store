<?php
// inc/connection.php
// Secure DB connection with basic error handling.

declare(strict_types=1);

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = ''; // wamp default
$DB_NAME = 'stocky_home';
$DB_PORT = 3306;

// turn off error display in production; here we keep it readable
mysqli_report(MYSQLI_REPORT_OFF);

function db_connect(): mysqli {
    global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT;
    $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, (int)$DB_PORT);
    if ($mysqli->connect_errno) {
        // Log error (to file in real app) and show a generic message
        error_log("DB connection failed: " . $mysqli->connect_error);
        header('HTTP/1.1 500 Internal Server Error');
        exit('Database connection error. Please try later.');
    }
    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}
