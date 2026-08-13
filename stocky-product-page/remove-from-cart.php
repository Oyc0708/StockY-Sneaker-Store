<?php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';

$cart_id = (int)($_POST['cart_id'] ?? 0);
if ($cart_id <= 0) {
    header("Location: cart.php");
    exit;
}

$mysqli = db_connect();
$stmt = $mysqli->prepare("DELETE FROM cart WHERE id = ?");
$stmt->bind_param("i", $cart_id);
$stmt->execute();
$stmt->close();
$mysqli->close();

header("Location: cart.php");
exit;
