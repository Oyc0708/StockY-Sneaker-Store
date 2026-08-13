<?php
session_start();
require_once __DIR__ . '/connection.php';

$user_id = $_SESSION['user_id'] ?? null;
$selected_address_id = $_SESSION['selected_address_id'] ?? null;

// Fetch cart items
if (!$user_id) {
    $session_id = session_id();
    $stmt = $pdo->prepare("
        SELECT c.id AS cart_id, c.product_id, c.size, c.quantity, p.name, p.brand, p.image, p.lowest_price
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.session_id = :session
    ");
    $stmt->execute([':session' => $session_id]);
} else {
    $stmt = $pdo->prepare("
        SELECT c.id AS cart_id, c.product_id, c.size, c.quantity, p.name, p.brand, p.image, p.lowest_price
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = :uid
    ");
    $stmt->execute([':uid' => $user_id]);
}

$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['lowest_price'] * $item['quantity'];
}

// Fetch addresses
$addresses = [];
if ($user_id) {
    $stmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = :uid");
    $stmt->execute([':uid' => $user_id]);
    $addresses = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Stocky</title>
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
    <div class="checkout-left">
        <!-- Shipping Address -->
        <h2>Shipping Address</h2>
        <?php if (!empty($addresses)): ?>
            <?php foreach ($addresses as $addr): ?>
                <div class="address-card">
                    <p><?= htmlspecialchars($addr['fullname']) ?>, <?= htmlspecialchars($addr['phone']) ?></p>
                    <p><?= htmlspecialchars($addr['line1']) ?> <?= htmlspecialchars($addr['line2']) ?></p>
                    <p><?= htmlspecialchars($addr['city']) ?>, <?= htmlspecialchars($addr['state']) ?> <?= htmlspecialchars($addr['postal']) ?></p>
                    <p><?= htmlspecialchars($addr['country']) ?></p>
                    <div class="address-actions">
                        <form action="select-address.php" method="POST">
                            <input type="hidden" name="address_id" value="<?= $addr['id'] ?>">
                            <button type="submit" class="btn btn-primary">Select</button>
                        </form>
                        <a href="edit-address.php?id=<?= $addr['id'] ?>" class="btn">Edit</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No saved addresses. <a href="save-address.php">Add Address</a></p>
        <?php endif; ?>

        <!-- Payment Methods -->
        <h2>Payment Method</h2>
        <form action="process-checkout.php" method="POST">
            <div class="pay-option" onclick="selectPayment('card')">
                <div class="pay-option__left">
                    <span class="pay-option__title">Credit/Debit Card</span>
                </div>
                <div class="chevron">&#8250;</div>
            </div>
            <div class="details card-form hidden" id="card-form">
                <input type="text" name="card_name" placeholder="Name on Card" class="input">
                <input type="text" name="card_number" placeholder="Card Number" class="input">
                <input type="text" name="expiry" placeholder="MM/YY" class="input">
                <input type="text" name="cvc" placeholder="CVC" class="input">
                <label><input type="checkbox" name="save_method"> Save card for future</label>
            </div>

            <div class="pay-option" onclick="selectPayment('paypal')">
                <div class="pay-option__left">
                    <span class="pay-option__title">PayPal</span>
                </div>
                <div class="chevron">&#8250;</div>
            </div>

            <input type="hidden" name="payment_method" id="payment_method" value="">
            <div class="actions">
                <button type="submit" class="btn btn-primary">Place Order</button>
            </div>
        </form>
    </div>

    <div class="checkout-right">
        <h2>Order Summary</h2>
        <div class="cart-summary">
            <div class="summary-list">
                <?php foreach ($cart_items as $item): ?>
                    <div class="summary-item">
                        <img src="../stocky-home-page/<?= htmlspecialchars($item['image']) ?>" class="summary-img" alt="<?= htmlspecialchars($item['name']) ?>">
                        <div class="summary-text">
                            <div class="summary-title"><?= htmlspecialchars($item['name']) ?></div>
                            <div class="summary-meta"><?= htmlspecialchars($item['brand']) ?> | Size: <?= htmlspecialchars($item['size']) ?> | Qty: <?= $item['quantity'] ?></div>
                        </div>
                        <div class="summary-price">RM <?= number_format($item['lowest_price'] * $item['quantity'], 2) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="summary-total">Total: RM <?= number_format($total, 2) ?></div>
        </div>
    </div>
</main>

<footer class="sx-footer">
    <p>&copy; <?= date('Y') ?> Stocky. All rights reserved.</p>
</footer>

<script>
function selectPayment(method){
    document.getElementById('payment_method').value = method;
    document.getElementById('card-form').classList.toggle('hidden', method !== 'card');
}
</script>
</body>
</html>
