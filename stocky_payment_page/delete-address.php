<?php
// stocky-payment-page/delete-address.php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';

$mysqli = db_connect();
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header("Location: ../stocky-home-page/index.php");
    exit;
}

$address_id = $_GET['id'] ?? null;
if (!$address_id) {
    die("No address ID provided.");
}

// Verify the address belongs to the logged-in user
$stmt = $mysqli->prepare("SELECT id FROM addresses WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $address_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
$address = $res->fetch_assoc();
$stmt->close();

if (!$address) {
    die("Address not found or unauthorized.");
}

// Delete the address
$stmt = $mysqli->prepare("DELETE FROM addresses WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $address_id, $user_id);
$stmt->execute();
$stmt->close();

// If deleted address was the selected one, clear session
if (isset($_SESSION['selected_address_id']) && $_SESSION['selected_address_id'] == $address_id) {
    unset($_SESSION['selected_address_id']);
}

header("Location: index.php");
exit;
