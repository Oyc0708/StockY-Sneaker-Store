// cart.js - request get-cart-count.php and update header badge
async function updateCartBadge() {
  try {
    const res = await fetch('get-cart-count.php', { cache: 'no-store' });
    const data = await res.json();
    const el = document.getElementById('sx-cart-count');
    if (el) el.textContent = data.count || 0;
  } catch (e) {
    console.error('cart count error', e);
  }
}
updateCartBadge();
setInterval(updateCartBadge, 8000);
