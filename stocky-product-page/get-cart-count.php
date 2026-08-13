<?php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';
header('Content-Type: application/json');

$mysqli = db_connect();
$session = session_id();
$user_id = $_SESSION['user_id'] ?? null;

if ($user_id) {
    $stmt = $mysqli->prepare("SELECT COALESCE(SUM(quantity),0) AS total FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
} else {
    $stmt = $mysqli->prepare("SELECT COALESCE(SUM(quantity),0) AS total FROM cart WHERE session_id = ?");
    $stmt->bind_param("s", $session);
}
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();
$mysqli->close();

echo json_encode(['count' => (int)($row['total'] ?? 0)]);
