<?php
session_start();
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';

$mysqli = db_connect();

// Get product by ID (fallback to latest if none)
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $mysqli->prepare("SELECT id, name, brand, image, lowest_price FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
} else {
    $stmt = $mysqli->prepare("SELECT id, name, brand, image, lowest_price FROM products ORDER BY created_at DESC LIMIT 1");
}
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
$stmt->close();
if (!$product) die("Product not found.");

// Example sizes
$sizes = ["4","4.5","5","5.5","6","6.5","7","7.5","8","8.5","9","9.5","10","10.5","11","11.5","12","12.5","13"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?=htmlspecialchars($product['brand'] . ' ' . $product['name'])?> - StockY</title>
<link rel="stylesheet" href="style/style.css">
</head>
<body>

<header class="header">
    <a href="../stocky-home-page/index.php" class="logo">Stock<span>Y</span></a>
    <nav class="nav-right">
        <a href="../stocky-home-page/index.php" class="back-home">Back to Home</a>
    </nav>
</header>

<div class="product-page">

  <!-- Left: Product Image -->
  <div class="product-image">
    <img src="<?=htmlspecialchars($product['image'])?>" alt="<?=htmlspecialchars($product['name'])?>">
  </div>

  <!-- Right: Product Info -->
  <div class="product-info">
    <div class="product-brand"><?=htmlspecialchars($product['brand'])?></div>
    <h1 class="product-name"><?=htmlspecialchars($product['name'])?></h1>
    <div class="product-price">RM<?=number_format($product['lowest_price'], 2)?></div>

    <form action="add-to-cart.php" method="POST" class="add-cart-form">
      <input type="hidden" name="id" value="<?=$product['id']?>">

      <div class="size-selector">
        <label for="size">Select Size:</label>
        <select name="size" id="size" required>
          <option value="">--Select Size (US)--</option>
          <?php foreach ($sizes as $s): ?>
            <option value="<?=$s?>"><?=$s?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="quantity-row">
        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" min="1" max="10" value="1">
      </div>

      <div class="button-row">
        <button type="submit" class="buy-btn">Buy Now</button>
        <button type="submit" class="cart-btn">Add to Cart</button>
      </div>
    </form>
  </div>

</div>

<!-- Related Products Section -->
<div class="related-products">
  <h3>Related Products</h3>
  <div class="related-grid">
    <?php
    $relStmt = $mysqli->prepare("SELECT id, name, brand, image, lowest_price FROM products WHERE id != ? ORDER BY created_at DESC LIMIT 4");
    $relStmt->bind_param("i", $product['id']);
    $relStmt->execute();
    $relRes = $relStmt->get_result();
    while ($rel = $relRes->fetch_assoc()): ?>
      <a href="index.php?id=<?=$rel['id']?>" class="rp-link">
        <div class="related-item">
          <img src="<?=htmlspecialchars($rel['image'])?>" alt="<?=htmlspecialchars($rel['name'])?>">
          <div class="related-name"><?=htmlspecialchars($rel['brand'] . ' ' . $rel['name'])?></div>
          <div class="related-price">$<?=number_format($rel['lowest_price'], 2)?></div>
        </div>
      </a>
    <?php endwhile;
    $relStmt->close();
    $mysqli->close();
    ?>
  </div>
</div>

</body>
</html>
