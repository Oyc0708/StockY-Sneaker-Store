<?php
// stocky-payment-page/select-address.php
session_start();
require_once __DIR__ . '/connection.php';

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['address_id'])) {
    $address_id = (int) $_POST['address_id'];

    // 🟢 Verify the address belongs to this user
    $stmt = $pdo->prepare("SELECT id FROM addresses WHERE id = :id AND user_id = :uid");
    $stmt->execute([':id' => $address_id, ':uid' => $user_id]);
    $row = $stmt->fetch();

    if ($row) {
        $_SESSION['selected_address_id'] = $address_id;
    }
}

header("Location: index.php");
exit;
