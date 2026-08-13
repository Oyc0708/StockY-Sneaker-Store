<?php
// header.php
session_start();
?>
<header class="sx-header">
  <div class="sx-header-inner">
    <a href="../stocky-home-page/index.php" class="sx-logo">Stock<span>Y</span></a>

    <div class="sx-search">
      <form action="products.php" method="GET" class="sx-search-form">
        <input name="q" type="search" placeholder="Search products" aria-label="Search" />
      </form>
    </div>

    <nav class="sx-nav">
      <a href="../stocky-home-page/index.php" class="sx-nav-link">Back to Home</a>
      <a href="products.php" class="sx-nav-link">Products</a>
      <a href="cart.php" class="sx-nav-link sx-cart-link" title="Cart">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M6 6h15l-1.5 9h-12L6 6z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="10" cy="20" r="1" fill="currentColor"/>
          <circle cx="18" cy="20" r="1" fill="currentColor"/>
        </svg>
        <span id="sx-cart-count" class="sx-cart-count">0</span>
      </a>
    </nav>
  </div>
</header>

<script src="cart.js" defer></script>
