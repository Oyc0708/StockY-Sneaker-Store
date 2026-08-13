<?php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';

$mysqli = db_connect();

$user_id = $_SESSION['user_id'] ?? null; // logged-in user
$session_id = session_id();

$product_id = (int)($_POST['id'] ?? 0);
$quantity = max(1, (int)($_POST['quantity'] ?? 1));
$size = $_POST['size'] ?? '';

if (!$size) die("Please select a size.");

// Check product exists
$stmt = $mysqli->prepare("SELECT id, name, brand, image, lowest_price FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
$stmt->close();
if (!$product) die("Product not found.");

// Insert or update cart item
$stmt = $mysqli->prepare("
    INSERT INTO cart (user_id, session_id, product_id, size, quantity)
    VALUES (?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)
");
$stmt->bind_param("isisi", $user_id, $session_id, $product_id, $size, $quantity);
$stmt->execute();
$stmt->close();

header("Location: cart.php");
exit;
