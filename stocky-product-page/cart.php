<?php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';

$mysqli = db_connect();
if (!$mysqli) {
    die("Database connection failed");
}

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

if ($user_id) {
    $sql = "
        SELECT c.id AS cart_id, c.quantity, c.size,
               p.id AS product_id, p.name, p.brand, p.image, p.lowest_price, c.session_id
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE (c.user_id = ? OR c.session_id = ?)
    ";
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $mysqli->error);
    }
    $stmt->bind_param("is", $user_id, $session_id);
} else {
    $sql = "
        SELECT c.id AS cart_id, c.quantity, c.size,
               p.id AS product_id, p.name, p.brand, p.image, p.lowest_price, c.session_id
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.session_id = ?
    ";
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $mysqli->error);
    }
    $stmt->bind_param("s", $session_id);
}

$stmt->execute();
$res = $stmt->get_result();
$cartItems = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$totalPrice = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart - StockY</title>
<link rel="stylesheet" href="style/style.css">
</head>
<body>

<header class="header">
    <a href="../stocky-home-page/index.php" class="logo">Stock<span>Y</span></a>
    <nav class="nav-right">
        <a href="../stocky-home-page/index.php" class="back-home">Back to Home</a>
    </nav>
</header>

<main class="cart-page">

<h1>Your Cart</h1>

<?php if (empty($cartItems)): ?>
    <div class="empty-cart">
        <img class="empty-cart-icon" src="images/empty-cart2.png" alt="Empty Cart">
        <p>Your cart is empty.</p>
        <a href="../stocky-home-page/index.php" class="btn-continue">Browse Products</a>
    </div>
<?php else: ?>
    <div class="cart-container">
    <?php foreach ($cartItems as $item):
        $lineTotal = $item['lowest_price'] * $item['quantity'];
        $totalPrice += $lineTotal;
    ?>
        <div class="cart-item">
            <div class="cart-image">
                <img src="<?=htmlspecialchars($item['image'])?>" alt="<?=htmlspecialchars($item['name'])?>">
            </div>
            <div class="cart-info">
                <div class="cart-name">
                    <?=htmlspecialchars($item['brand'] . ' ' . $item['name'])?> - Size: <?=htmlspecialchars($item['size'])?>
                </div>
                <div class="cart-price">RM<?=number_format($item['lowest_price'],2)?></div>

                <form action="update-cart.php" method="POST" class="number-input">
                    <input type="hidden" name="cart_id" value="<?=$item['cart_id']?>">
                    <button type="submit" name="action" value="decrease">-</button>
                    <input type="number" name="quantity" min="0" max="10" value="<?=$item['quantity']?>" onchange="this.form.submit()">
                    <button type="submit" name="action" value="increase">+</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

    <div class="pay-btn-container">
        <h3>Total: RM<?=number_format($totalPrice,2)?></h3>
        <a href="../stocky_payment_page/index.php"><button class="pay-btn">Checkout</button></a>
    </div>
<?php endif; ?>

</main>

</body>
</html>
