<?php
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: products.php"); exit; }

$mysqli = db_connect();
$stmt = $mysqli->prepare("SELECT id,name,brand,image,description,lowest_price,highest_price FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
$stmt->close();
$mysqli->close();

if (!$product) { header("Location: products.php"); exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?=htmlspecialchars($product['brand'].' '.$product['name'])?> — StockY</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
  <div class="product-page">
    <div class="product-image">
      <img src="<?=htmlspecialchars($product['image'])?>" alt="<?=htmlspecialchars($product['name'])?>">
    </div>
    <div class="product-info">
      <div class="brand"><?=htmlspecialchars($product['brand'])?></div>
      <div class="name"><?=htmlspecialchars($product['name'])?></div>
      <div class="price">RM<?=number_format((float)$product['lowest_price'],2)?></div>

      <form action="add-to-cart.php" method="post" style="margin-top:18px;">
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
        <label>Quantity</label>
        <input type="number" name="quantity" value="1" min="1" style="width:80px; margin-left:8px;">
        <div style="margin-top:14px;">
          <button class="btn btn-buy" type="submit">Buy now</button>
          <button class="btn btn-add" type="submit" formaction="add-to-cart.php">Add to cart</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
