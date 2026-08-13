document.addEventListener('DOMContentLoaded', () => {
  const methods = document.querySelectorAll('.method');
  const continueBtn = document.getElementById('continueBtn');
  const detailsPanel = document.getElementById('detailsPanel');
  let active = null;
  const total = 129.99; // example total — replace dynamically if needed
  const loggedIn = true; // replace with PHP session value if available

  methods.forEach(m => {
    m.addEventListener('click', () => {
      methods.forEach(el => el.classList.remove('active'));
      m.classList.add('active');
      active = m.dataset.method;
      renderDetails(active);
    });
  });

  function renderDetails(method){
    detailsPanel.classList.remove('hidden');

    if(method === 'Card'){
      detailsPanel.innerHTML = `
        <form method="post" action="process-checkout.php" id="cardForm">
          <h3>Enter card details</h3>
          <div class="form-grid">
            <div class="full"><label>Cardholder Name</label><input id="cardName" name="card_name" class="input" required></div>
            <div class="full"><label>Card Number</label><input id="cardNumber" name="card_number" class="input" inputmode="numeric" pattern="\\d{13,19}" required></div>
            <div><label>Expiry (MM/YY)</label><input id="cardExp" name="expiry" class="input" placeholder="MM/YY" pattern="\\d{2}/\\d{2}" required></div>
            <div><label>CVV</label><input id="cardCvv" name="cvc" class="input" inputmode="numeric" pattern="\\d{3,4}" required></div>
          </div>
          ${ loggedIn ? `
          <div style="margin-top:10px;">
            <label>
              <input type="checkbox" name="save_method" value="1">
              Save this payment method for future purchases
            </label>
          </div>` : '' }
          <input type="hidden" name="method" value="Card">
          <input type="hidden" name="total" value="${total}">
        </form>
      `;
      const inputs = ['cardNumber','cardName','cardExp','cardCvv'].map(id=>document.getElementById(id));
      inputs.forEach(i=>i.addEventListener('input',updateContinue));
    } else {
      detailsPanel.innerHTML = `
        <h3>${method}</h3>
        <p>This is a demo only. No real ${method} integration.</p>
        <form method="post" action="process-checkout.php" id="walletForm">
          <input type="hidden" name="method" value="${method}">
          <input type="hidden" name="total" value="${total}">
        </form>
      `;
      continueBtn.disabled = false;
    }
  }

  function updateContinue(){
    const num   = document.getElementById('cardNumber').value;
    const name  = document.getElementById('cardName').value;
    const exp   = document.getElementById('cardExp').value;
    const cvv   = document.getElementById('cardCvv').value;
    continueBtn.disabled = !(num && name && exp && cvv);
  }

  continueBtn.addEventListener('click', () => {
    if (!active) return;

    if (active === 'Card') {
      const form = document.getElementById('cardForm');
      if (form) form.submit();
    } else {
      const form = document.getElementById('walletForm');
      if (form) form.submit();
    }
  });
});
