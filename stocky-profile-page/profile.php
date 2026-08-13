<?php
// profile.php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../stocky-login-page/login.php");
  exit;
}

require_once "../stocky-login-page/config.php"; // provides $conn (mysqli)

// fetch basic user
$user_id = (int) $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

if (!$user) {
  session_destroy();
  header("Location: ../stocky-login-page/login.php");
  exit;
}

// fetch addresses
$stmt = $conn->prepare("SELECT id, fullname, phone, line1, line2, city, state, postal, country, is_default FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$addresses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// fetch sizes
$stmt = $conn->prepare("SELECT shoe_size, apparel_size FROM sizes WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$sizes = $stmt->get_result()->fetch_assoc();
$stmt->close();

// fetch favorite lists
$stmt = $conn->prepare("SELECT id, name FROM favorite_lists WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$favorites = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// fetch portfolio items
$stmt = $conn->prepare("SELECT id, name, category, qty, price, note FROM portfolio_items WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$portfolio = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($_COOKIE['theme'] ?? 'dark') ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>My Profile | StockY</title>
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
</head>
<body>
  <header class="header">
    <a href="../stocky-home-page/index.php" class="logo">Stock<span>Y</span></a>
    <nav class="nav-links">
      <a href="../stocky-home-page/index.php">Back to Home</a>
    </nav>
  </header>

  <div class="main-layout">
    <aside class="sidebar">
      <div class="user-name" id="sidebar-username"><?= htmlspecialchars($user['name']) ?></div>
      <nav class="sidebar-nav">
        <a href="#" class="nav-item active" data-content="profile-content">
          <i class="far fa-user"></i>
          <div class="item-details">
            <span class="item-title">Profile</span>
            <span class="item-description">Shipping, Email, Password, Shoe Size</span>
          </div>
        </a>
        <a href="#" class="nav-item" data-content="favorites-content">
          <i class="far fa-heart"></i>
          <div class="item-details">
            <span class="item-title">Favorites</span>
            <span class="item-description">Items and lists you've saved</span>
          </div>
        </a>
        <a href="#" class="nav-item" data-content="portfolio-content">
          <i class="fas fa-chart-pie"></i>
          <div class="item-details">
            <span class="item-title">Portfolio</span>
            <span class="item-description">See the value of your items</span>
          </div>
        </a>
        <a href="#" class="nav-item" data-content="settings-content">
          <i class="fas fa-cog"></i>
          <div class="item-details">
            <span class="item-title">Settings</span>
            <span class="item-description">Security and Notifications</span>
          </div>
        </a>
        <a href="../stocky-login-page/logout.php" class="nav-item logout">
          <i class="fas fa-sign-out-alt"></i>
          <span class="item-title">Log Out</span>
        </a>
      </nav>
    </aside>

    <main class="content-wrapper">
      <!-- Profile -->
      <div id="profile-content" class="content-area active profile-content">
        <h2>Profile</h2>

        <div class="settings-section" id="pi-section">
          <h3>
            Personal Information
            <button class="edit-button" 
              onclick="window.location.href='/stocky/stocky-profile-page/profile-edit.php'">Edit</button>
          </h3>
          <div class="info-grid">
            <div>
              <p>Name</p>
              <p class="value" id="pi-name"><?= htmlspecialchars($user['name']) ?></p>
            </div>
            <div>
              <p>Email Address</p>
              <p class="value" id="pi-email"><?= htmlspecialchars($user['email']) ?></p>
            </div>
          </div>
        </div>

        <!-- Addresses -->
        <div class="settings-section" id="addr-section">
          <h3>
            Shipping Addresses
            <button class="add-button" id="addr-add-btn">Add</button>
          </h3>

          <div id="address-list">
            <?php if (empty($addresses)): ?>
              <p class="no-address">You do not have a shipping address saved.</p>
            <?php else: ?>
              <?php foreach ($addresses as $a): ?>
                <div class="settings-section address-item" data-id="<?= (int)$a['id'] ?>">
                  <h4 style="display:flex;justify-content:space-between;align-items:center;">
                    <span><?= htmlspecialchars($a['fullname']) ?> <?= $a['is_default'] ? '<span class="beta">Default</span>' : '' ?></span>
                    <span>
                      <button class="btn-secondary addr-edit" data-id="<?= (int)$a['id'] ?>">Edit</button>
                      <form method="post" action="address-save.php" style="display:inline">
                        <input type="hidden" name="action" value="delete"/>
                        <input type="hidden" name="id" value="<?= (int)$a['id'] ?>"/>
                        <button class="btn-secondary" type="submit" onclick="return confirm('Delete this address?')">Delete</button>
                      </form>
                    </span>
                  </h4>
                  <p><?= htmlspecialchars($a['line1']) ?><?= $a['line2'] ? ', ' . htmlspecialchars($a['line2']) : '' ?></p>
                  <p><?= htmlspecialchars($a['city']) ?>, <?= htmlspecialchars($a['state']) ?> <?= htmlspecialchars($a['postal']) ?></p>
                  <p><?= htmlspecialchars($a['country']) ?> • <?= htmlspecialchars($a['phone']) ?></p>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Sizes -->
        <div class="settings-section" id="sizes-section">
          <h3>
            Size Preferences
            <button class="edit-button" id="sizes-edit-btn">Edit</button>
          </h3>
          <div class="size-options">
            <div>
              <p>My Shoe Sizes</p>
              <p class="value" id="size-shoe"><?= htmlspecialchars($sizes['shoe_size'] ?? '—') ?></p>
            </div>
            <div>
              <p>My Apparel Sizes</p>
              <p class="value" id="size-apparel"><?= htmlspecialchars($sizes['apparel_size'] ?? '—') ?></p>
            </div>
          </div>
        </div>
      </div>

      <!-- Favorites -->
      <div id="favorites-content" class="content-area">
        <h2>Favorites</h2>
        <button class="create-list-button" id="fav-create-list-btn">Create List</button>
        <div id="favorites-lists">
          <?php if (empty($favorites)): ?>
            <div class="empty-state">
              <h3>No favorite lists yet</h3>
            </div>
          <?php else: ?>
            <?php foreach ($favorites as $f): ?>
              <div class="settings-section fav-item">
                <h4 style="display:flex;justify-content:space-between;align-items:center;">
                  <span><?= htmlspecialchars($f['name']) ?></span>
                  <span>
                    <form method="post" action="favorites-save.php" style="display:inline">
                      <input type="hidden" name="action" value="delete"/>
                      <input type="hidden" name="id" value="<?= (int)$f['id'] ?>"/>
                      <button class="btn-secondary" type="submit">Delete</button>
                    </form>
                  </span>
                </h4>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Portfolio -->
      <div id="portfolio-content" class="content-area">
        <h2>Your Portfolio</h2>
        <button class="add-item-button" id="pf-add-item-btn">Add Item</button>
        <div id="portfolio-total" class="settings-section">
            <br></br>
          <h3>Total Value</h3>
          <p id="portfolio-sum">$<?php
            $sum = 0;
            foreach ($portfolio as $it) $sum += ($it['qty'] * $it['price']);
            echo number_format((float)$sum, 2);
          ?></p>
        </div>

        <div id="portfolio-list">
          <?php if (empty($portfolio)): ?>
            <div class="error-message-box"><p>No items in portfolio yet.</p></div>
          <?php else: ?>
            <?php foreach ($portfolio as $it): ?>
              <div class="settings-section">
                <h4 style="display:flex;justify-content:space-between;align-items:center;">
                  <span><?= htmlspecialchars($it['name']) ?></span>
                  <span>
                    <form method="post" action="portfolio-save.php" style="display:inline">
                      <input type="hidden" name="action" value="delete"/>
                      <input type="hidden" name="id" value="<?= (int)$it['id'] ?>"/>
                      <button class="btn-secondary" type="submit">Delete</button>
                    </form>
                  </span>
                </h4>
                <p><?= (int)$it['qty'] ?> × $<?= number_format((float)$it['price'],2) ?> = $<?= number_format((float)$it['qty'] * $it['price'],2) ?></p>
                <?php if ($it['note']): ?><p style="color:var(--text-dim)">Note: <?= htmlspecialchars($it['note']) ?></p><?php endif; ?>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Settings -->
      <div id="settings-content" class="content-area">
        <h2>Account Settings</h2>
        <div class="settings-section">
          <h3>Dark Color Theme <span class="beta">Beta</span></h3>
          <button class="toggle-button" id="dark-toggle">Turn Off</button>
        </div>
      </div>
    </main>
  </div>

  <!-- Modals -->
  <!-- Address modal -->
  <div class="modal" id="addr-modal" aria-hidden="true">
    <div class="modal-content">
      <h3 id="addr-modal-title">Add Address</h3>
      <form id="addr-form" method="post" action="address-save.php">
        <input type="hidden" name="id" id="addr-id" value="-1"/>
        <input type="hidden" name="action" value="save"/>
        <div class="form-row two">
          <div>
            <label for="addr-fullname">Full Name</label>
            <input id="addr-fullname" name="fullname" type="text" required/>
          </div>
          <div>
            <label for="addr-phone">Phone</label>
            <input id="addr-phone" name="phone" type="text" required/>
          </div>
        </div>
        <div class="form-row">
          <label for="addr-line1">Address Line 1</label>
          <input id="addr-line1" name="line1" type="text" required/>
        </div>
        <div class="form-row">
          <label for="addr-line2">Address Line 2 (Optional)</label>
          <input id="addr-line2" name="line2" type="text"/>
        </div>
        <div class="form-row three">
          <div>
            <label for="addr-city">City</label>
            <input id="addr-city" name="city" type="text" required/>
          </div>
          <div>
            <label for="addr-state">State</label>
            <input id="addr-state" name="state" type="text" required/>
          </div>
          <div>
            <label for="addr-postal">Postal Code</label>
            <input id="addr-postal" name="postal" type="text" required/>
          </div>
        </div>
        <div class="form-row">
          <label for="addr-country">Country</label>
          <input id="addr-country" name="country" type="text" required/>
        </div>
        <div class="form-row checkbox">
          <label><input id="addr-default" name="is_default" value="1" type="checkbox"/> Set as default</label>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn-secondary" data-close="#addr-modal">Cancel</button>
          <button type="submit" class="btn-primary">Save Address</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Sizes modal -->
  <div class="modal" id="sizes-modal" aria-hidden="true">
    <div class="modal-content">
      <h3>Edit Size Preferences</h3>
      <form id="sizes-form" method="post" action="sizes-save.php">
        <input type="hidden" name="action" value="save"/>
        <div class="form-row two">
          <div>
            <label for="size-shoe-input">Shoe Size (US)</label>
            <select id="size-shoe-input" name="shoe_size">
              <option value="">—</option>
              <?php foreach (['5','5.5','6','6.5','7','7.5','8','8.5','9','9.5','10','10.5','11','11.5','12','12.5','13','13.5'] as $opt): ?>
                <option value="<?= $opt ?>" <?= (isset($sizes['shoe_size']) && $sizes['shoe_size']==$opt)?'selected':'' ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="size-apparel-input">Apparel Size</label>
            <select id="size-apparel-input" name="apparel_size">
              <option value="">—</option>
              <?php foreach (['XS','S','M','L','XL','XXL'] as $opt): ?>
                <option value="<?= $opt ?>" <?= (isset($sizes['apparel_size']) && $sizes['apparel_size']==$opt)?'selected':'' ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn-secondary" data-close="#sizes-modal">Cancel</button>
          <button type="submit" class="btn-primary">Save Sizes</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Favorites modal -->
  <div class="modal" id="favorites-modal" aria-hidden="true">
    <div class="modal-content">
      <h3>Create Favorite List</h3>
      <form id="favorites-form" method="post" action="favorites-save.php">
        <input type="hidden" name="action" value="save"/>
        <div class="form-row">
          <label for="fav-name-input">List Name</label>
          <input id="fav-name-input" name="name" type="text" required/>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn-secondary" data-close="#favorites-modal">Cancel</button>
          <button type="submit" class="btn-primary">Create</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Portfolio modal -->
  <div class="modal" id="portfolio-modal" aria-hidden="true">
    <div class="modal-content">
      <h3>Add Portfolio Item</h3>
      <form id="portfolio-form" method="post" action="portfolio-save.php">
        <input type="hidden" name="action" value="save"/>
        <div class="form-row two">
          <div>
            <label for="pf-name">Name</label>
            <input id="pf-name" name="name" type="text" required/>
          </div>
          <div>
            <label for="pf-category">Category</label>
            <select id="pf-category" name="category">
              <option value="products">Sneakers</option>
              <option value="nfts">Luxury Items</option>
            </select>
          </div>
        </div>
        <div class="form-row three">
          <div><label for="pf-qty">Quantity</label><input id="pf-qty" name="qty" type="number" min="1" value="1" required/></div>
          <div><label for="pf-price">Unit Price (MYR)</label><input id="pf-price" name="price" type="number" min="0" step="0.01" value="0" required/></div>
          <div><label for="pf-note">Note (optional)</label><input id="pf-note" name="note" type="text"/></div>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn-secondary" data-close="#portfolio-modal">Cancel</button>
          <button type="submit" class="btn-primary">Add</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal-backdrop" id="modal-backdrop" aria-hidden="true"></div>

  <script src="script.js"></script>
</body>
</html>
