<?php
session_start();
require_once __DIR__ . 'connection.php';

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

// Fetch cart items
if ($user_id) {
    $stmt = $pdo->prepare("
        SELECT c.id, c.size, c.quantity, p.name, p.brand, p.image, p.lowest_price
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ");
    $stmt->execute([$user_id]);
} else {
    $stmt = $pdo->prepare("
        SELECT c.id, c.size, c.quantity, p.name, p.brand, p.image, p.lowest_price
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.session_id = ?
    ");
    $stmt->execute([$session_id]);
}
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['lowest_price'] * $item['quantity'];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout | StockY</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="sx-header">
  <div class="sx-header__inner">
    <a class="sx-logo" href="../stocky-home-page/index.php">
      <img src="assets/stocky-logo.png" alt="StockY" height="28">
    </a>
    <nav class="sx-nav">
      <a href="../stocky-home-page/index.php" class="sx-link">Back to Home</a>
    </nav>
  </div>
</header>

<main class="sx-main">
  <section class="product">
    <button class="back-btn" onclick="window.location.href='../stocky-product-page/cart.php'">← Back</button>
    <h1 class="product__title">Checkout</h1>

    <?php if (empty($cart_items)): ?>
      <p>Your cart is empty.</p>
    <?php else: ?>
      <div class="cart-summary">
        <?php foreach ($cart_items as $c): ?>
          <div class="summary-row">
            <img src="<?=htmlspecialchars($c['image'])?>" alt="<?=htmlspecialchars($c['name'])?>" class="summary-img">
            <div class="summary-info">
              <strong><?=htmlspecialchars($c['brand'].' '.$c['name'])?></strong><br>
              Size: <?=htmlspecialchars($c['size'])?> | Qty: <?= (int)$c['quantity'] ?><br>
              RM<?= number_format($c['lowest_price'],2) ?> each
            </div>
          </div>
        <?php endforeach; ?>
        <div class="summary-total">
          <strong>Total: RM<?= number_format($total,2) ?></strong>
        </div>
      </div>
    <?php endif; ?>
  </section>

  <aside class="payments">
    <h2>Payment Method</h2>

    <!-- Payment options -->
    <div id="payOptions">
      <button class="pay-option" data-method="card">
        <img src="assets/card.png" class="icon-big"> Credit / Debit Card
      </button>
      <button class="pay-option" data-method="paypal">
        <img src="assets/paypal.svg" class="icon-big"> PayPal
      </button>
      <button class="pay-option" data-method="applepay">
        <img src="assets/applepay.png" class="icon-big"> Apple Pay
      </button>
      <button class="pay-option" data-method="googlepay">
        <img src="assets/googlepay.png" class="icon-big"> Google Pay
      </button>
      <button class="pay-option" data-method="alipay">
        <img src="assets/alipay.png" class="icon-big"> Alipay
      </button>
    </div>

    <!-- Card form -->
    <form method="post" action="process-checkout.php" id="cardForm" class="details hidden">
      <input type="hidden" name="payment_method" value="card">
      <h3>Enter Card Details</h3>
      <div class="form-grid">
        <div class="full"><label>Cardholder Name</label><input type="text" name="card_name" required></div>
        <div class="full"><label>Card Number</label><input type="text" name="card_number" pattern="\d{13,19}" required></div>
        <div><label>Expiry (MM/YY)</label><input type="text" name="expiry" pattern="\d{2}/\d{2}" required></div>
        <div><label>CVC</label><input type="text" name="cvc" pattern="\d{3,4}" required></div>
      </div>
      <?php if ($user_id): ?>
        <label><input type="checkbox" name="save_method" value="1"> Save this payment method</label>
      <?php endif; ?>
      <div class="actions">
        <button type="button" class="btn btn-muted" id="cancelBtn">Cancel</button>
        <button type="submit" class="btn btn-primary">Pay RM<?= number_format($total,2) ?></button>
      </div>
    </form>

    <!-- Hidden quick-pay form -->
    <form method="post" action="process-checkout.php" id="quickPayForm" class="hidden">
      <input type="hidden" name="payment_method" id="quickMethod">
    </form>
  </aside>
</main>

<footer class="sx-footer">
  <p>&copy; <?=date('Y')?> StockY. All Rights Reserved.</p>
</footer>

<script>
const payOptions = document.querySelectorAll('.pay-option');
const cardForm = document.getElementById('cardForm');
const payOptionsBox = document.getElementById('payOptions');
const cancelBtn = document.getElementById('cancelBtn');
const quickPayForm = document.getElementById('quickPayForm');
const quickMethodInput = document.getElementById('quickMethod');

payOptions.forEach(btn => {
  btn.addEventListener('click', () => {
    const method = btn.dataset.method;

    if (method === 'card') {
      // Show card form
      payOptionsBox.classList.add('hidden');
      cardForm.classList.remove('hidden');
    } else {
      // Quick checkout for other methods
      quickMethodInput.value = method;
      quickPayForm.submit();
    }
  });
});

cancelBtn.addEventListener('click', () => {
  cardForm.classList.add('hidden');
  payOptionsBox.classList.remove('hidden');
});
</script>
</body>
</html>
