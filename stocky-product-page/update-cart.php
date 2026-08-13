<?php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';
$mysqli = db_connect();

$cart_id = (int)($_POST['cart_id'] ?? 0);
$action = $_POST['action'] ?? null;
$newQty = isset($_POST['quantity']) ? max(0,(int)$_POST['quantity']) : null;

// Fetch current quantity
$stmt = $mysqli->prepare("SELECT quantity FROM cart WHERE id = ?");
$stmt->bind_param("i", $cart_id);
$stmt->execute();
$res = $stmt->get_result();
$item = $res->fetch_assoc();
$stmt->close();

if (!$item) {
    header("Location: cart.php");
    exit;
}

$quantity = $item['quantity'];
if ($action === "increase") $quantity++;
elseif ($action === "decrease") $quantity = max(0, $quantity-1);
elseif ($newQty !== null) $quantity = $newQty;

// Update or delete
if ($quantity === 0) {
    $stmt = $mysqli->prepare("DELETE FROM cart WHERE id = ?");
    $stmt->bind_param("i", $cart_id);
} else {
    $stmt = $mysqli->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $quantity, $cart_id);
}
$stmt->execute();
$stmt->close();

header("Location: cart.php");
exit;
