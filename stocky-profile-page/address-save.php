<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../stocky-login-page/login.php");
  exit;
}
require_once "../stocky-login-page/config.php";

$user_id = (int) $_SESSION['user_id'];

$id = (int)($_POST['id'] ?? 0);
$fullname = trim($_POST['fullname'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$line1 = trim($_POST['line1'] ?? '');
$line2 = trim($_POST['line2'] ?? '');
$city = trim($_POST['city'] ?? '');
$state = trim($_POST['state'] ?? '');
$postal = trim($_POST['postal'] ?? '');
$country = trim($_POST['country'] ?? '');
$is_default = isset($_POST['is_default']) ? 1 : 0;

if ($fullname && $phone && $line1 && $city && $state && $postal && $country) {
  if ($id > 0) {
    $stmt = $conn->prepare("UPDATE addresses 
      SET fullname=?, phone=?, line1=?, line2=?, city=?, state=?, postal=?, country=?, is_default=? 
      WHERE id=? AND user_id=?");
    $stmt->bind_param("ssssssssiii", $fullname, $phone, $line1, $line2, $city, $state, $postal, $country, $is_default, $id, $user_id);
    $stmt->execute();
    $stmt->close();
  } else {
    $stmt = $conn->prepare("INSERT INTO addresses (user_id, fullname, phone, line1, line2, city, state, postal, country, is_default) 
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssssi", $user_id, $fullname, $phone, $line1, $line2, $city, $state, $postal, $country, $is_default);
    $stmt->execute();
    $stmt->close();
  }
}

header("Location: profile.php");
exit;
