<?php
require_once __DIR__ . '/../stocky-home-page/inc/connection.php';
$mysqli = db_connect();
$stmt = $mysqli->prepare("SELECT id,name,brand,image,lowest_price FROM products ORDER BY created_at DESC LIMIT 48");
$stmt->execute();
$res = $stmt->get_result();
$products = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$mysqli->close();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Products — StockY</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
  <div class="grid">
    <?php foreach ($products as $p): ?>
      <div class="card">
        <a href="product.php?id=<?= (int)$p['id'] ?>">
          <img src="<?=htmlspecialchars($p['image'])?>" alt="<?=htmlspecialchars($p['name'])?>">
        </a>
        <div class="title"><?=htmlspecialchars($p['brand'] . ' ' . $p['name'])?></div>
        <div class="price">RM<?=number_format((float)$p['lowest_price'],2)?></div>
        <form action="add-to-cart.php" method="post">
          <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
          <input type="number" name="quantity" value="1" min="1" style="width:66px; margin-right:8px;">
          <button class="btn btn-add" type="submit">Add to Cart</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
