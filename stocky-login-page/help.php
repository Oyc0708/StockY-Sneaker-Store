<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Help Center | StockY</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Help Center</h1>

    <div class="faq">
      <h3>❓ How do I reset my password?</h3>
      <p>Click <em>Forgot Password?</em> on the login page and enter your email. If an account exists, we’ll send a reset link.</p>

      <h3>❓ I didn’t receive a confirmation email</h3>
      <p>Check your spam folder. If it’s not there, <a href="#">contact support</a>.</p>

      <h3>❓ How do I contact StockX support?</h3>
      <p>Email us at <a href="mailto:support@stockxclone.com">support@stockxclone.com</a></p>

      <h3>❓ How can I return an item?</h3>
      <p>Login to your account and go to "My Orders" → "Request Return".</p>
    </div>

    <br>
    <a href="logout.php">Logout</a>
  </div>
</body>
</html>
