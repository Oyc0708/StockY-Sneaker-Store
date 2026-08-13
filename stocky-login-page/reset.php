<?php
require "config.php";
$message = "";
$token = $_GET["token"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["token"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    if ($password !== $confirm) {
        $message = "⚠ Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT id, reset_token_exp FROM users WHERE reset_token=?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (strtotime($row["reset_token_exp"]) < time()) {
                $message = "⚠ Token expired.";
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $upd = $conn->prepare("UPDATE users SET password_hash=?, reset_token=NULL, reset_token_exp=NULL WHERE id=?");
                $upd->bind_param("si", $hash, $row["id"]);
                $upd->execute();
                $message = "✅ Password updated! <a href='login.php'>Login</a>";
                $upd->close();
            }
        } else {
            $message = "⚠ Invalid token.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Reset Password | StockY</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Reset Password</h1>
    <?php if ($message) echo "<div class='msg'>$message</div>"; ?>
    <form method="post">
      <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
      <input type="password" name="password" placeholder="New Password" required>
      <input type="password" name="confirm" placeholder="Confirm Password" required>
      <button type="submit">Update Password</button>
    </form>
  </div>
</body>
</html>
