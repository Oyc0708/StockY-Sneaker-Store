<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/inc/connection.php';

// Check login / guest status
$userName = $_SESSION['username'] ?? $_SESSION['user_name'] ?? null;
$isGuest  = $_SESSION['guest'] ?? false;
$isLoggedIn = !empty($userName); // guest sessions do NOT count as logged-in

$mysqli = db_connect();

// Fetch featured products
$featured_products = [];
try {
    $stmt = $mysqli->prepare("SELECT id, name, brand, slug, image, lowest_price, 
    highest_price FROM products ORDER BY created_at DESC LIMIT 6");
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $featured_products[] = $r;
    }
    $stmt->close();
} catch (Exception $e) {
    error_log("Index fetch error: " . $e->getMessage());
}
$mysqli->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>StockY — Home</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand"><a href="index.php">Stock<span class="accent">Y</span></a></div>
      <form id="searchForm" class="search-form" action="/" method="GET" onsubmit="return false;">
        <input id="searchInput" name="q" type="search" placeholder="Search for brand, color, etc." 
          aria-label="search">
        <button id="searchBtn" type="submit">Search</button>
      </form>
      <nav class="nav">
        <a href="../stocky-product-page/cart.php" class="nav-link cart-icon" title="Cart">
          <img src="images/cart-icon.jpg" alt="Cart" class="cart-img" />
        </a>
      <?php if ($isLoggedIn): ?>
        <a href="../stocky-profile-page/profile.php" class="nav-link user-icon" 
          title="<?=htmlspecialchars($userName)?>">
          <img src="images/user-icon.jpg" alt="<?=htmlspecialchars($userName)?>" class="user-img">
        </a>
        <a href="../stocky-login-page/logout.php" class="nav-link">Logout</a>
      <?php else: ?>
        <!-- Not logged in (includes guests) -->
        <a href="../stocky-login-page/login.php" class="nav-link" id="loginLink">Log In</a>
      <?php endif; ?>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container hero-inner">
        <div class="hero-copy">
          <h1>Buy & Sell Authentic Sneakers</h1>
          <p>Real-time market prices, verified products, transparent fee structure.</p>
          <a href="#products" class="btn">Shop Featured</a>

          <div class="trust-badges">
            <br>
            <span>✔ Verified Authentic</span>
            <span>🔒 Secure Transactions</span>
            <span>⚡ Real-time Market Pricing</span>
          </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
          <img src="images/banner2.jpeg" alt="Sneakers hero">
        </div>
      </div>
    </section>

    <section id="products" class="container products-section">
      <div class="section-head">
        <h2>Featured</h2>
        <div class="small">Latest added</div>
      </div>

      <div id="productGrid" class="product-grid">
        <?php foreach ($featured_products as $p): ?>

          <article class="product-card" data-id="<?=$p['id']?>">
            <a href="../stocky-product-page/index.php?id=<?=$p['id']?>" class="product-link">
              <div class="product-image">
                <img loading="lazy" src="<?=htmlspecialchars($p['image'])?>" 
                  alt="<?=htmlspecialchars($p['name'])?>">
              </div>
              <div class="product-body">
                <h3 class="product-title"><?=htmlspecialchars($p['brand'] . ' ' . $p['name'])?></h3>
                <div class="product-price">
                  Lowest: RM<?=number_format((float)$p['lowest_price'], 2)?>
                </div>
                <div class="extra-info">Tap to view details</div>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="load-more-wrap">
        <button id="loadMoreBtn" class="btn ghost">Load More</button>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <small>&copy; <?=date('Y')?> StockY. All Rights Reserved.</small>
    </div>
  </footer>

  <div id="productModal" class="modal" aria-hidden="true" role="dialog">
    <div class="modal-content">
      <button id="modalClose" class="modal-close" aria-label="Close">×</button>
      <div id="modalBody"></div>
    </div>
  </div>

  <script>const API_BASE = 'api/product.php';</script>
  <script src="js/main.js" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const loginLink = document.getElementById('loginLink');
      if (loginLink) {
        const justLoggedIn = localStorage.getItem('justLoggedIn');
        if (justLoggedIn) {
          localStorage.removeItem('justLoggedIn');
          const userName = localStorage.getItem('currentUserName') || 'User';
          const nav = loginLink.parentElement;

          const userIcon = document.createElement('a');
          userIcon.href = '../stocky-profile-page/profile.php';
          userIcon.className = 'nav-link user-icon newly-added';
          userIcon.title = userName;
          userIcon.innerHTML = `<img src="images/user-icon.jpg" alt="${userName}" class="user-img">`;

          const logoutLink = document.createElement('a');
          logoutLink.href = '../stocky-login-page/logout.php';
          logoutLink.className = 'nav-link';
          logoutLink.textContent = 'Logout';

          nav.replaceChild(userIcon, loginLink);
          nav.appendChild(logoutLink);

          setTimeout(() => {
            userIcon.classList.remove('newly-added');
          }, 300);
        }
      }
    });
  </script>
</body>
</html>