<?php
session_start();
require 'config.php';

$error = "";

// Handle login form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                $_SESSION['username'] = $name; // compatibility

                // Mark real login for client-side UI update and clear any guest marker
                echo "<script>
                    localStorage.setItem('justLoggedIn', 'true');
                    localStorage.setItem('currentUserName', '" . htmlspecialchars($name, ENT_QUOTES) . "');
                    localStorage.removeItem('guestLogin');
                    window.location.href = 'http://localhost/stocky/stocky-home-page/index.php';
                </script>";
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
        $stmt->close();
    }
}

// Handle "guest login"
// NOTE: do NOT set any server-side $_SESSION['guest'] here — we rely on localStorage only
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guest'])) {
    // Do NOT set $_SESSION['guest'] to avoid server-side rendering as "logged in"
    echo "<script>
        localStorage.removeItem('justLoggedIn');
        localStorage.setItem('guestLogin', 'true');
        localStorage.setItem('currentUserName', 'Guest');
        window.location.href = 'http://localhost/stocky/stocky-home-page/index.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Stocky</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Login</h1>

    <?php if (!empty($error)): ?>
      <div class="form-error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login">Login</button>
    </form>

    <form method="POST" action="login.php" style="margin-top: 1rem;">
      <button type="submit" name="guest" class="btn ghost">Use Without an Account</button>
    </form>

    <p class="alt-help">Don't have an account? <a href="signup.php">Sign Up</a></p>
  </div>
</body>
</html>
