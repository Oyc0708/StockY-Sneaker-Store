<?php
// stocky-payment-page/my-orders.php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';

// 🔐 Require login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../stocky-login-page/login.php");
    exit;
}

$mysqli = db_connect();
$user_id = (int)$_SESSION['user_id'];

// Fetch orders
$stmt = $mysqli->prepare("
    SELECT o.id, o.total, o.payment_method, o.status, o.created_at,
           a.fullname, a.line1, a.line2, a.city, a.state, a.postal, a.country
    FROM orders o
    JOIN addresses a ON o.address_id = a.id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders - Stocky</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="sx-header">
    <div class="sx-header__inner">
      <div class="sx-logo"><a href="../stocky-home-page/index.php"><img src="../assets/logo.png" alt="Stocky"></a></div>
      <nav><a href="../stocky-cart-page/cart.php">🛒 Cart</a></nav>
    </div>
  </header>

  <main class="sx-main">
    <h1 class="product__title">My Orders</h1>

    <?php if (empty($orders)): ?>
      <p>You don’t have any orders yet.</p>
      <a href="../stocky-home-page/index.php" class="btn btn-primary">Start Shopping</a>
    <?php else: ?>
      <?php foreach ($orders as $order): ?>
        <?php
          // Fetch items for this order
          $stmt = $mysqli->prepare("
              SELECT oi.product_id, oi.size, oi.quantity, oi.price, p.name, p.brand, p.image
              FROM order_items oi
              JOIN products p ON oi.product_id = p.id
              WHERE oi.order_id = ?
          ");
          $stmt->bind_param("i", $order['id']);
          $stmt->execute();
          $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
          $stmt->close();
        ?>

        <div class="order-card">
          <div class="order-header">
            <h2>Order #<?= htmlspecialchars($order['id']) ?></h2>
            <span><?= htmlspecialchars(date("M d, Y", strtotime($order['created_at']))) ?></span>
          </div>

          <div class="order-details">
            <p><strong>Status:</strong> <?= htmlspecialchars(ucfirst($order['status'])) ?></p>
            <p><strong>Total:</strong> RM<?= number_format($order['total'], 2) ?></p>
            <p><strong>Payment:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
          </div>

          <div class="order-address">
            <h3>Shipping Address</h3>
            <p>
              <?= htmlspecialchars($order['fullname']) ?><br>
              <?= htmlspecialchars($order['line1']) ?> <?= htmlspecialchars($order['line2']) ?><br>
              <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?><br>
              <?= htmlspecialchars($order['postal']) ?>, <?= htmlspecialchars($order['country']) ?>
            </p>
          </div>

          <div class="order-items">
            <h3>Items</h3>
            <?php foreach ($items as $item): ?>
              <div class="summary-row">
                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="summary-img">
                <div class="summary-info">
                  <?= htmlspecialchars($item['brand'] . ' ' . $item['name']) ?><br>
                  Size: <?= htmlspecialchars($item['size']) ?> US<br>
                  Qty: <?= $item['quantity'] ?><br>
                  RM<?= number_format($item['price'], 2) ?> each
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </main>

  <footer class="sx-footer">
    <p>&copy; <?= date('Y') ?> Stocky. All rights reserved.</p>
  </footer>
</body>
</html>
<?php $mysqli->close(); ?>
