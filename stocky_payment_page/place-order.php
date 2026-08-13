<?php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';

$mysqli = db_connect();

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();
$address_id = $_SESSION['selected_address_id'] ?? null;
$payment_method = $_POST['payment_method'] ?? null;

if (!$address_id || !$payment_method) {
    die("Missing address or payment method.");
}

// Fetch cart items (include product image now)
if ($user_id) {
    $stmt = $mysqli->prepare("
        SELECT c.product_id, c.size, c.quantity, p.lowest_price, p.image
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ");
    $stmt->bind_param("i", $user_id);
} else {
    $stmt = $mysqli->prepare("
        SELECT c.product_id, c.size, c.quantity, p.lowest_price, p.image
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.session_id = ?
    ");
    $stmt->bind_param("s", $session_id);
}

if (!$stmt) {
    die("SQL Prepare failed: " . $mysqli->error);
}
$stmt->execute();
$res = $stmt->get_result();
$cart_items = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();

if (empty($cart_items)) {
    die("Cart is empty.");
}

// Calculate total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['lowest_price'] * $item['quantity'];
}

// Insert order
$stmt = $mysqli->prepare("
    INSERT INTO orders (user_id, session_id, address_id, total, payment_method)
    VALUES (?, ?, ?, ?, ?)
");
if (!$stmt) {
    die("SQL Prepare failed (orders): " . $mysqli->error);
}
$stmt->bind_param("isids", $user_id, $session_id, $address_id, $total, $payment_method);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

// Insert order items
$stmt = $mysqli->prepare("
    INSERT INTO order_items (order_id, product_id, size, quantity, price)
    VALUES (?, ?, ?, ?, ?)
");
if (!$stmt) {
    die("SQL Prepare failed (order_items): " . $mysqli->error);
}
foreach ($cart_items as $item) {
    $stmt->bind_param("iisid", $order_id, $item['product_id'], $item['size'], $item['quantity'], $item['lowest_price']);
    $stmt->execute();
}
$stmt->close();

// Clear cart
if ($user_id) {
    $stmt = $mysqli->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
} else {
    $stmt = $mysqli->prepare("DELETE FROM cart WHERE session_id = ?");
    $stmt->bind_param("s", $session_id);
}
$stmt->execute();
$stmt->close();

$mysqli->close();

header("Location: order-success.php?id=" . $order_id);
exit;
