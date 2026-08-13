<?php
// stocky-payment-page/order-success.php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';

$mysqli = db_connect();

$order_id = (int)($_GET['id'] ?? 0);
if ($order_id <= 0) {
    die("Invalid order.");
}

// Fetch order
$stmt = $mysqli->prepare("
    SELECT o.id, o.total, o.payment_method, o.status, o.created_at,
           a.fullname, a.phone, a.line1, a.line2, a.city, a.state, a.postal, a.country
    FROM orders o
    JOIN addresses a ON o.address_id = a.id
    WHERE o.id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found.");
}

// Fetch order items
$stmt = $mysqli->prepare("
    SELECT oi.product_id, oi.size, oi.quantity, oi.price, p.name, p.brand, p.image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Success - Stocky</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="sx-header">
    <div class="sx-header__inner">
      <div class="sx-logo"><img src="../assets/logo.png" alt="Stocky"></div>
    </div>
  </header>

  <main class="sx-main">
    <div>
      <h1 class="product__title">Order Confirmation</h1>
      <p>🎉 Thank you! Your order <strong>#<?= htmlspecialchars($order['id']) ?></strong> has been placed successfully.</p>

      <!-- 🟢 Shipping Address -->
      <section class="address-section">
        <h2>Shipping Address</h2>
        <div class="details">
          <strong><?= htmlspecialchars($order['fullname']) ?></strong><br>
          <?= htmlspecialchars($order['line1']) ?> <?= htmlspecialchars($order['line2']) ?><br>
          <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?><br>
          <?= htmlspecialchars($order['postal']) ?>, <?= htmlspecialchars($order['country']) ?><br>
          Phone: <?= htmlspecialchars($order['phone']) ?>
        </div>
      </section>

      <!-- 🟢 Payment Info -->
      <section class="payments">
        <h2>Payment Method</h2>
        <div class="details">
          <?= htmlspecialchars($order['payment_method']) ?><br>
          Status: <?= htmlspecialchars(ucfirst($order['status'])) ?><br>
          Date: <?= htmlspecialchars($order['created_at']) ?>
        </div>
      </section>

      <!-- 🟢 Actions -->
      <div class="actions" style="margin-top:20px;">
        <a href="../stocky-home-page/index.php" class="btn">⬅ Back to Home</a>
        <a href="../stocky-payment-page/my-orders.php" class="btn btn-primary">📦 View My Orders</a>
      </div>
    </div>

    <!-- 🟢 Order Summary -->
    <div class="cart-summary">
      <h3>Order Summary</h3>
      <?php foreach ($items as $item): ?>
        <div class="summary-row">
          <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="summary-img">
          <div class="summary-info">
            <?= htmlspecialchars($item['brand'] . ' ' . $item['name']) ?><br>
            Size: <?= htmlspecialchars($item['size']) ?><br>
            Qty: <?= $item['quantity'] ?><br>
            RM<?= number_format($item['price'], 2) ?> each
          </div>
        </div>
      <?php endforeach; ?>
      <div class="summary-total">Total: RM<?= number_format($order['total'], 2) ?></div>
    </div>
  </main>

  <footer class="sx-footer">
    <p>&copy; <?= date('Y') ?> Stocky. All rights reserved.</p>
  </footer>
</body>
</html>
