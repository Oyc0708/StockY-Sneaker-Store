<?php
$host = "localhost";
$user = "root";  // change if needed
$pass = "";      // change if MySQL has a password
$db   = "stocky_home";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}
?>