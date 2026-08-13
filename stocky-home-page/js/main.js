document.addEventListener("DOMContentLoaded", () => {
  const grid = document.getElementById("productGrid");
  const loadBtn = document.getElementById("loadMoreBtn");
  const searchInput = document.getElementById("searchInput");
  const searchForm = document.getElementById("searchForm");

  const API_BASE = "api/product.php";

  // Create suggestion dropdown
  let suggestionBox = document.getElementById("suggestionBox");
  if (!suggestionBox) {
    suggestionBox = document.createElement("ul");
    suggestionBox.id = "suggestionBox";
    suggestionBox.className = "suggestion-box";
    searchForm.appendChild(suggestionBox);
  }

  let offset = grid.querySelectorAll(".product-card").length;
  const limit = 6;
  let query = "";

  // Check for successful login and update UI if needed
  checkLoginStatus();

  async function fetchJson(url) {
    const res = await fetch(url, { cache: "no-store" });
    const text = await res.text();
    if (!res.ok) {
      try {
        const parsed = JSON.parse(text);
        throw new Error(parsed.error || parsed.message || `HTTP ${res.status}`);
      } catch {
        throw new Error(`Network error ${res.status}: ${text.slice(0, 300)}`);
      }
    }
    return JSON.parse(text);
  }

  async function fetchProducts(reset = false) {
    if (reset) {
      grid.innerHTML = "";
      offset = 0;
    }

    loadBtn.disabled = true;
    loadBtn.textContent = "Loading...";

    try {
      const url = `${API_BASE}?offset=${offset}&limit=${limit}&q=${encodeURIComponent(query)}`;
      const products = await fetchJson(url);

      let items;
      if (Array.isArray(products)) items = products;
      else if (products && Array.isArray(products.items)) items = products.items;
      else throw new Error("Unexpected API response shape");

      if (items.length === 0 && offset === 0) {
        grid.innerHTML = `<p>No products found for "${escapeHtml(query)}".</p>`;
        loadBtn.style.display = "none";
        return;
      }

      if (items.length === 0) {
        loadBtn.textContent = "No more products";
        loadBtn.disabled = true;
        return;
      }

      items.forEach((p) => {
        const card = document.createElement("article");
        card.className = "product-card";
        card.dataset.id = p.id;
        card.innerHTML = `
        <a href="../stocky-product-page/index.php?id=${p.id}" class="product-link">
          <div class="product-image">
            <img loading="lazy" src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}">
          </div>
          <div class="product-body">
            <h3 class="product-title">${escapeHtml(p.brand)} ${escapeHtml(p.name)}</h3>
            <div class="price-box">
              <span class="lowest">Lowest Ask: ${formatPrice(p.lowest_price)}</span>
              <span class="highest">Highest Bid: ${formatPrice(p.highest_price)}</span>
            </div>
          </div>
        </a>
        `;
        grid.appendChild(card);
      });

      offset += items.length;
      loadBtn.disabled = false;
      loadBtn.textContent = "Load more";
      loadBtn.style.display = "inline-block"; // always visible when items exist
    } catch (err) {
      console.error(err);
      loadBtn.disabled = false;
      loadBtn.textContent = "Load more";
    }
  }

  // Load more button
  loadBtn.addEventListener("click", () => fetchProducts(false));

  // Search form
  searchForm.addEventListener("submit", (e) => {
    e.preventDefault();
    query = searchInput.value.trim();
    suggestionBox.innerHTML = "";
    fetchProducts(true);
  });

  // Live suggestions
  let typingTimer;
  searchInput.addEventListener("input", () => {
    clearTimeout(typingTimer);
    const val = searchInput.value.trim();
    query = val;

    if (val === "") {
      suggestionBox.innerHTML = "";
      return;
    }

    typingTimer = setTimeout(async () => {
      try {
        let sres = await fetchJson(`api/suggestions.php?q=${encodeURIComponent(val)}`);
        suggestionBox.innerHTML = "";

        if (!Array.isArray(sres) && sres && Array.isArray(sres.items)) {
          sres = sres.items;
        }

        if (Array.isArray(sres) && sres.length > 0) {
          sres.forEach((s) => {
            const li = document.createElement("li");
            const priceText = s.lowest_price !== undefined ? ` — Lowest Ask: ${formatPrice(s.lowest_price)}` : "";
            li.textContent = `${s.brand} ${s.name}${priceText}`;
            li.tabIndex = 0;
            li.addEventListener("click", () => {
              searchInput.value = `${s.brand} ${s.name}`;
              query = searchInput.value;
              suggestionBox.innerHTML = "";
              fetchProducts(true);
            });
            suggestionBox.appendChild(li);
          });
        }
      } catch (err) {
        console.error("Suggestion error:", err);
      }
    }, 300);
  });

  document.addEventListener("click", (e) => {
    if (!searchForm.contains(e.target)) {
      suggestionBox.innerHTML = "";
    }
  });

  // Check login status and update UI
  function checkLoginStatus() {
    const loginLink = document.getElementById('loginLink');
    if (loginLink) {
      const justLoggedIn = localStorage.getItem('justLoggedIn');
      const guestLogin = localStorage.getItem('guestLogin');

      // Only update UI if it's a real login (not guest)
      if (justLoggedIn && !guestLogin) {
        localStorage.removeItem('justLoggedIn');
        updateLoginUI();
      }
    }
  }

  function updateLoginUI() {
    const loginLink = document.getElementById('loginLink');
    if (loginLink) {
      const userName = localStorage.getItem('currentUserName') || 'User';
      const nav = loginLink.parentElement;
      
      // Create user icon element
      const userIcon = document.createElement('a');
      userIcon.href = '../stocky-profile-page/profile.php';
      userIcon.className = 'nav-link user-icon newly-added';
      userIcon.title = userName;
      userIcon.innerHTML = `<img src="images/user-icon.jpg" 
        alt="${escapeHtml(userName)}" class="user-img">`;
      
      // Create logout link
      const logoutLink = document.createElement('a');
      logoutLink.href = '../stocky-login-page/logout.php';
      logoutLink.className = 'nav-link';
      logoutLink.textContent = 'Logout';
      
      // Replace login link with user icon and logout
      nav.replaceChild(userIcon, loginLink);
      nav.appendChild(logoutLink);
      
      // Remove animation class after animation completes
      setTimeout(() => {
        userIcon.classList.remove('newly-added');
      }, 300);
    }
  }

  function formatPrice(p) {
    const n = parseFloat(p);
    if (Number.isNaN(n)) return "0.00";
    return n.toFixed(2);
  }

  function escapeHtml(text) {
    if (!text) return "";
    return String(text).replace(/[&<>"']/g, (m) => {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[m];
    });
  }
});