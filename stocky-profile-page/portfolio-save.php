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
  $name = trim($_POST['name'] ?? '');
  if ($name !== '') {
    $stmt = $conn->prepare("INSERT INTO favorite_lists (user_id, name) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $name);
    $stmt->execute();
    $stmt->close();
  }
}

if ($action === 'delete') {
  $id = (int)($_POST['id'] ?? 0);
  if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM favorite_lists WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $stmt->close();
  }
}

header("Location: profile.php");
exit;
