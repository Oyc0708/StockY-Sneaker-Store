<?php
// stocky-payment-page/save-address.php
session_start();
require_once __DIR__ . '/connection.php';

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $line1    = trim($_POST['line1'] ?? '');
    $line2    = trim($_POST['line2'] ?? '');
    $city     = trim($_POST['city'] ?? '');
    $state    = trim($_POST['state'] ?? '');
    $postal   = trim($_POST['postal'] ?? '');
    $country  = trim($_POST['country'] ?? '');
    $is_default = isset($_POST['is_default']) ? 1 : 0;

    if ($fullname && $phone && $line1 && $city && $state && $postal && $country) {
        if ($is_default) {
            // 🟢 Clear existing defaults
            $pdo->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = :uid")
                ->execute([':uid' => $user_id]);
        }

        $stmt = $pdo->prepare("
            INSERT INTO addresses (user_id, fullname, phone, line1, line2, city, state, postal, country, is_default)
            VALUES (:uid, :fullname, :phone, :line1, :line2, :city, :state, :postal, :country, :is_default)
        ");

        $stmt->execute([
            ':uid' => $user_id,
            ':fullname' => $fullname,
            ':phone' => $phone,
            ':line1' => $line1,
            ':line2' => $line2,
            ':city' => $city,
            ':state' => $state,
            ':postal' => $postal,
            ':country' => $country,
            ':is_default' => $is_default,
        ]);

        $_SESSION['selected_address_id'] = $pdo->lastInsertId();
    }
}

header("Location: index.php");
exit;
