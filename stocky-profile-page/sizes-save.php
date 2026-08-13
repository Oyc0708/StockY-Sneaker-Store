<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../stocky-login-page/login.php");
  exit;
}
require_once "../stocky-login-page/config.php";

$user_id = (int) $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'save') {
  $shoe = trim($_POST['shoe_size'] ?? '');
  $apparel = trim($_POST['apparel_size'] ?? '');

  // If row exists update else insert
  $stmt = $conn->prepare("SELECT id FROM sizes WHERE user_id = ?");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $stmt->store_result();
  if ($stmt->num_rows) {
    $stmt->bind_result($sid);
    $stmt->fetch();
    $stmt->close();
    $upd = $conn->prepare("UPDATE sizes SET shoe_size = ?, apparel_size = ? WHERE user_id = ?");
    $upd->bind_param("ssi", $shoe, $apparel, $user_id);
    $upd->execute();
    $upd->close();
  } else {
    $stmt->close();
    $ins = $conn->prepare("INSERT INTO sizes (user_id, shoe_size, apparel_size) VALUES (?, ?, ?)");
    $ins->bind_param("iss", $user_id, $shoe, $apparel);
    $ins->execute();
    $ins->close();
  }
  header("Location: profile.php");
  exit;
}

header("Location: profile.php");
exit;
