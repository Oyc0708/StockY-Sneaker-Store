<?php
// stocky-payment-page/edit-address.php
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

// Fetch address
$stmt = $mysqli->prepare("SELECT * FROM addresses WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $address_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
$address = $res->fetch_assoc();
$stmt->close();

if (!$address) {
    die("Address not found.");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $phone    = trim($_POST['phone']);
    $line1    = trim($_POST['line1']);
    $line2    = trim($_POST['line2']);
    $city     = trim($_POST['city']);
    $state    = trim($_POST['state']);
    $postal   = trim($_POST['postal']);
    $country  = trim($_POST['country']);
    $is_default = isset($_POST['is_default']) ? 1 : 0;

    if ($fullname && $phone && $line1 && $city && $state && $postal && $country) {
        if ($is_default) {
            $stmt = $mysqli->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();
        }

        $stmt = $mysqli->prepare("
            UPDATE addresses
            SET fullname=?, phone=?, line1=?, line2=?, city=?, state=?, postal=?, country=?, is_default=?
            WHERE id=? AND user_id=?
        ");
        $stmt->bind_param("ssssssssiii",
            $fullname, $phone, $line1, $line2, $city, $state, $postal, $country,
            $is_default, $address_id, $user_id
        );
        $stmt->execute();
        $stmt->close();

        $_SESSION['selected_address_id'] = $address_id;

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Address</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="header">
  <a href="../stocky-home-page/index.php" class="logo">Stock<span>Y</span></a>
  <nav class="nav">
    <a href="index.php" class="nav-link back-home">Back to Payment</a>
  </nav>
</header>

<main class="sx-main">
  <div>
    <h2>Edit Address</h2>
    <form method="post" class="details">
      <input type="text" name="fullname" placeholder="Full Name" class="input full"
             value="<?php echo htmlspecialchars($address['fullname']); ?>" required>
      <input type="text" name="phone" placeholder="Phone Number" class="input full"
             value="<?php echo htmlspecialchars($address['phone']); ?>" required>
      <input type="text" name="line1" placeholder="Address Line 1" class="input full"
             value="<?php echo htmlspecialchars($address['line1']); ?>" required>
      <input type="text" name="line2" placeholder="Address Line 2" class="input full"
             value="<?php echo htmlspecialchars($address['line2']); ?>">
      <input type="text" name="city" placeholder="City" class="input" 
             value="<?php echo htmlspecialchars($address['city']); ?>" required>
      <input type="text" name="state" placeholder="State" class="input" 
             value="<?php echo htmlspecialchars($address['state']); ?>" required>
      <input type="text" name="postal" placeholder="Postal Code" class="input" 
             value="<?php echo htmlspecialchars($address['postal']); ?>" required>
      <input type="text" name="country" placeholder="Country" class="input full" 
             value="<?php echo htmlspecialchars($address['country']); ?>" required>
      <label>
        <input type="checkbox" name="is_default" <?php if ($address['is_default']) echo 'checked'; ?>>
        Set as default
      </label>
      <div class="actions">
        <button type="submit" class="btn btn-primary">Update Address</button>
      </div>
    </form>
  </div>
</main>

<footer class="sx-footer">
  <p>&copy; <?php echo date("Y"); ?> Stocky. All rights reserved.</p>
</footer>
</body>
</html>
