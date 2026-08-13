<?php
session_start();
require_once __DIR__ . '/connection.php';

$user_id = $_SESSION['user_id'] ?? null;
$selected_address_id = $_SESSION['selected_address_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!$user_id || !$selected_address_id) {
    exit('⚠️ You must select or add a shipping address before checkout.');
}

// Confirm selected address belongs to user
$stmt = $pdo->prepare("SELECT * FROM addresses WHERE id = :id AND user_id = :uid");
$stmt->execute([
    ':id' => $selected_address_id,
    ':uid' => $user_id
]);
$address = $stmt->fetch();
if (!$address) {
    exit('⚠️ Invalid address selection.');
}

// ✅ Payment method
$method = $_POST['payment_method'] ?? null;
if (!$method) {
    exit('⚠️ No payment method selected.');
}

// ✅ Fetch cart items
$stmt = $pdo->prepare("
    SELECT c.id, c.product_id, c.size, c.quantity, p.name, p.brand, p.image, p.lowest_price
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($cart_items)) {
    exit('⚠️ Your cart is empty.');
}

// Calculate total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['lowest_price'] * $item['quantity'];
}

try {
    $pdo->beginTransaction();

    // ✅ Insert order
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, address_id, payment_method, total_amount, status, created_at)
        VALUES (:uid, :addr, :method, :total, 'pending', NOW())
    ");
    $stmt->execute([
        ':uid'    => $user_id,
        ':addr'   => $selected_address_id,
        ':method' => $method,
        ':total'  => $total
    ]);
    $order_id = $pdo->lastInsertId();

    // ✅ Insert order items
    $stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, size, quantity, price)
        VALUES (:oid, :pid, :size, :qty, :price)
    ");
    foreach ($cart_items as $item) {
        $stmt->execute([
            ':oid'   => $order_id,
            ':pid'   => $item['product_id'],
            ':size'  => $item['size'],
            ':qty'   => $item['quantity'],
            ':price' => $item['lowest_price']
        ]);
    }

    // ✅ Clear cart
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);

    // ✅ Demo card saving
    if ($method === 'card') {
        $card_name   = trim($_POST['card_name'] ?? '');
        $card_number = trim($_POST['card_number'] ?? '');
        $expiry      = trim($_POST['expiry'] ?? '');
        $cvc         = trim($_POST['cvc'] ?? '');

        if (!$card_name || !$card_number || !$expiry || !$cvc) {
            throw new Exception('Missing card details.');
        }

        if ($user_id && isset($_POST['save_method'])) {
            $stmt = $pdo->prepare("
                INSERT INTO payment_methods (user_id, brand, last4, expiry, token)
                VALUES (:user_id, :brand, :last4, :expiry, :token)
            ");
            $stmt->execute([
                ':user_id' => $user_id,
                ':brand'   => 'Card',
                ':last4'   => substr(preg_replace('/\D/', '', $card_number), -4),
                ':expiry'  => $expiry,
                ':token'   => bin2hex(random_bytes(10)) // demo only
            ]);
        }
    }

    $pdo->commit();

    // ✅ Styled success screen
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Order Confirmation</title>
        <link rel="stylesheet" href="styles.css">
        <style>
            .confirmation-container {
                max-width: 700px;
                margin: 40px auto;
                background: #fff;
                padding: 30px;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                text-align: center;
            }
            .confirmation-container h2 {
                color: #2ecc71;
                margin-bottom: 15px;
            }
            .confirmation-container p {
                margin: 6px 0;
                color: #444;
            }
            .confirmation-container .address {
                margin: 20px 0;
                padding: 15px;
                background: #f9f9f9;
                border-radius: 8px;
                text-align: left;
            }
            .btn-home {
                display: inline-block;
                margin-top: 20px;
                padding: 12px 20px;
                background: #2ecc71;
                color: #fff;
                text-decoration: none;
                border-radius: 8px;
                font-weight: bold;
                transition: background 0.2s;
            }
            .btn-home:hover {
                background: #27ae60;
            }
        </style>
    </head>
    <body>
        <div class="confirmation-container">
            <h2>✅ Order Placed Successfully!</h2>
            <p>Thank you for shopping with us.</p>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars(ucfirst($method)) ?></p>

            <h3>📦 Shipping to:</h3>
            <div class="address">
                <p><?= htmlspecialchars($address['fullname']) ?></p>
                <p><?= htmlspecialchars($address['line1']) . " " . htmlspecialchars($address['line2']) ?></p>
                <p><?= htmlspecialchars($address['city']) ?>, <?= htmlspecialchars($address['state']) ?></p>
                <p><?= htmlspecialchars($address['postal']) ?>, <?= htmlspecialchars($address['country']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($address['phone']) ?></p>
            </div>

            <a href="../stocky-home-page/index.php" class="btn-home">← Continue Shopping</a>
        </div>
    </body>
    </html>
    <?php

} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Checkout failed: " . $e->getMessage());
    exit('❌ Payment / Order failed: ' . $e->getMessage());
}
