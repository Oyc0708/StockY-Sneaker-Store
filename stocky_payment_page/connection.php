<?php
// stocky-payment-page/connection.php
declare(strict_types=1);

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = ''; // WAMP default
$DB_NAME = 'stocky_home';
$DB_PORT = 3306;

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;port=$DB_PORT;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Log actual error and show generic message
    error_log("DB connection failed (payment): " . $e->getMessage());
    header('HTTP/1.1 500 Internal Server Error');
    exit('Database connection error. Please try later.');
}
