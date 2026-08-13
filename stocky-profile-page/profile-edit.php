<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../stocky-login-page/login.php");
  exit;
}
require_once "../stocky-login-page/config.php";

$user_id = (int) $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);

  $upd = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
  $upd->bind_param("ssi", $name, $email, $user_id);
  $upd->execute();
  $upd->close();

  // Update session and redirect back
  $_SESSION['user_name'] = $name;
  header("Location: profile.php?updated=1");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Edit Profile</title>
  <link rel="stylesheet" href="style.css"/>
</head>
<body class="single-page">
  <header class="header">
    <a href="profile.php" class="logo">StockY</a>
    <div class="page-title">Edit Personal Information</div>
  </header>

  <main class="content-wrapper">
    <div class="settings-section">
      <form method="post">
        <div class="form-row">
          <label for="edit-name">Name</label>
          <input id="edit-name" name="name" type="text" value="<?= htmlspecialchars($user['name']) ?>" required/>
        </div>
        <div class="form-row">
          <label for="edit-email">Email Address</label>
          <input id="edit-email" name="email" type="email" value="<?= htmlspecialchars($user['email']) ?>" required/>
        </div>
        <div class="form-actions">
          <a class="btn-secondary-link" href="profile.php">Cancel</a>
          <button class="btn-primary" type="submit">Save</button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
